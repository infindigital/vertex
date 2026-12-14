<?php
/**
 * Theme Customizer — makes brand color, contact details, social links and
 * footer text editable from Appearance → Customize (no code required).
 *
 * @package Vertex_Line_Solutions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Read a theme option (Customizer setting) with a default.
 */
function vls_opt( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

/**
 * Strip a phone number down to tel: digits.
 */
function vls_tel( $num ) {
	return preg_replace( '/[^0-9+]/', '', (string) $num );
}

/**
 * Darken a hex color by a percentage (used for button hover / --accent-dark).
 */
function vls_darken( $hex, $percent ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( 3 === strlen( $hex ) ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( 6 !== strlen( $hex ) ) {
		return '#' . $hex;
	}
	$r = max( 0, min( 255, hexdec( substr( $hex, 0, 2 ) ) - round( 2.55 * $percent ) ) );
	$g = max( 0, min( 255, hexdec( substr( $hex, 2, 2 ) ) - round( 2.55 * $percent ) ) );
	$b = max( 0, min( 255, hexdec( substr( $hex, 4, 2 ) ) - round( 2.55 * $percent ) ) );
	return sprintf( '#%02x%02x%02x', $r, $g, $b );
}

/**
 * Default option values (mirror the launch design).
 */
function vls_defaults() {
	return array(
		'vls_accent_color'     => '#FF902D',
		'vls_show_topbar'      => false,
		'vls_topbar_text'      => __( 'Delivering Reliable, Certified Solutions for a Safer Workplace', 'vertex-line-solutions' ),
		'vls_phone_uae'        => '+971 521535979',
		'vls_phone_ksa'        => '+966 581249030',
		'vls_email'            => 'sales@vertexlinesolutions.com',
		'vls_whatsapp'         => '971521535979',
		'vls_facebook'         => 'https://facebook.com/vertexlinesolutions',
		'vls_instagram'        => 'https://www.instagram.com/vertexlinesolutions/',
		'vls_linkedin'         => 'https://www.linkedin.com/company/vertex-line-solutions/',
		'vls_footer_copyright' => __( 'Waiz Enterprise. All rights reserved.', 'vertex-line-solutions' ),
		'vls_contact_shortcode'=> '',
	);
}

/**
 * Register Customizer sections, settings and controls.
 */
function vls_customize_register( $wp_customize ) {
	$d = vls_defaults();

	// Allow live-preview refresh for the site title/tagline.
	$wp_customize->get_setting( 'blogname' )->transport        = 'postMessage';
	if ( $wp_customize->get_setting( 'blogdescription' ) ) {
		$wp_customize->get_setting( 'blogdescription' )->transport = 'postMessage';
	}

	/* ---- Panel: Vertex Theme Options ---- */
	$wp_customize->add_panel( 'vls_panel', array(
		'title'    => __( 'Vertex Theme Options', 'vertex-line-solutions' ),
		'priority' => 20,
	) );

	/* Section: Brand & Colors */
	$wp_customize->add_section( 'vls_brand', array(
		'title' => __( 'Brand & Colors', 'vertex-line-solutions' ),
		'panel' => 'vls_panel',
	) );
	$wp_customize->add_setting( 'vls_accent_color', array(
		'default'           => $d['vls_accent_color'],
		'sanitize_callback' => 'sanitize_hex_color',
		'transport'         => 'postMessage',
	) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'vls_accent_color', array(
		'label'       => __( 'Accent Color', 'vertex-line-solutions' ),
		'description' => __( 'Buttons, links and highlights throughout the site.', 'vertex-line-solutions' ),
		'section'     => 'vls_brand',
	) ) );

	/* Section: Top Bar & Contact */
	$wp_customize->add_section( 'vls_contact', array(
		'title' => __( 'Top Bar & Contact', 'vertex-line-solutions' ),
		'panel' => 'vls_panel',
	) );
	$wp_customize->add_setting( 'vls_show_topbar', array(
		'default'           => $d['vls_show_topbar'],
		'sanitize_callback' => 'wp_validate_boolean',
	) );
	$wp_customize->add_control( 'vls_show_topbar', array(
		'label'       => __( 'Show top bar', 'vertex-line-solutions' ),
		'description' => __( 'Off matches the live site (header at the very top). Turn on for the message + phone bar above the header.', 'vertex-line-solutions' ),
		'section'     => 'vls_contact',
		'type'        => 'checkbox',
	) );
	$fields = array(
		'vls_topbar_text' => array( __( 'Top bar message', 'vertex-line-solutions' ), 'sanitize_text_field' ),
		'vls_phone_uae'   => array( __( 'UAE phone', 'vertex-line-solutions' ), 'sanitize_text_field' ),
		'vls_phone_ksa'   => array( __( 'KSA phone', 'vertex-line-solutions' ), 'sanitize_text_field' ),
		'vls_email'       => array( __( 'Email address', 'vertex-line-solutions' ), 'sanitize_email' ),
		'vls_whatsapp'    => array( __( 'WhatsApp number (digits only, incl. country code)', 'vertex-line-solutions' ), 'sanitize_text_field' ),
	);
	foreach ( $fields as $id => $meta ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $d[ $id ],
			'sanitize_callback' => $meta[1],
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $meta[0],
			'section' => 'vls_contact',
			'type'    => 'text',
		) );
	}

	/* Section: Social Links */
	$wp_customize->add_section( 'vls_social', array(
		'title' => __( 'Social Links', 'vertex-line-solutions' ),
		'panel' => 'vls_panel',
	) );
	foreach ( array(
		'vls_facebook'  => __( 'Facebook URL', 'vertex-line-solutions' ),
		'vls_instagram' => __( 'Instagram URL', 'vertex-line-solutions' ),
		'vls_linkedin'  => __( 'LinkedIn URL', 'vertex-line-solutions' ),
	) as $id => $label ) {
		$wp_customize->add_setting( $id, array(
			'default'           => $d[ $id ],
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( $id, array(
			'label'   => $label,
			'section' => 'vls_social',
			'type'    => 'url',
		) );
	}

	/* Section: Footer & Forms */
	$wp_customize->add_section( 'vls_footer', array(
		'title' => __( 'Footer & Forms', 'vertex-line-solutions' ),
		'panel' => 'vls_panel',
	) );
	$wp_customize->add_setting( 'vls_footer_copyright', array(
		'default'           => $d['vls_footer_copyright'],
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'vls_footer_copyright', array(
		'label'       => __( 'Footer copyright', 'vertex-line-solutions' ),
		'description' => __( 'The current year is added automatically before this text.', 'vertex-line-solutions' ),
		'section'     => 'vls_footer',
		'type'        => 'text',
	) );
	$wp_customize->add_setting( 'vls_contact_shortcode', array(
		'default'           => $d['vls_contact_shortcode'],
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'vls_contact_shortcode', array(
		'label'       => __( 'Homepage contact form shortcode', 'vertex-line-solutions' ),
		'description' => __( 'Paste a Contact Form 7 / WPForms shortcode to replace the demo form on the homepage.', 'vertex-line-solutions' ),
		'section'     => 'vls_footer',
		'type'        => 'text',
	) );
}
add_action( 'customize_register', 'vls_customize_register' );

/**
 * Output the accent color as CSS variables in the document head.
 */
function vls_customizer_css() {
	$accent = vls_opt( 'vls_accent_color', '#FF902D' );
	if ( ! $accent || strtolower( $accent ) === '#ff902d' ) {
		return; // Stylesheet default already applies.
	}
	$dark = vls_darken( $accent, 8 );
	?>
	<style id="vls-customizer-css">
		:root{--accent:<?php echo esc_html( $accent ); ?>;--accent-dark:<?php echo esc_html( $dark ); ?>;}
	</style>
	<?php
}
add_action( 'wp_head', 'vls_customizer_css', 20 );

/**
 * Live-preview JS for the Customizer.
 */
function vls_customize_preview_js() {
	wp_enqueue_script(
		'vls-customize-preview',
		get_template_directory_uri() . '/assets/js/customize-preview.js',
		array( 'customize-preview' ),
		VLS_VERSION,
		true
	);
}
add_action( 'customize_preview_init', 'vls_customize_preview_js' );
