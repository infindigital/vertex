<?php
/**
 * Vertex Line Solutions theme functions.
 *
 * @package Vertex_Line_Solutions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // No direct access.
}

if ( ! defined( 'VLS_VERSION' ) ) {
	define( 'VLS_VERSION', '1.0.0' );
}

/**
 * Return the URL to a file inside the theme's /assets directory.
 *
 * @param string $path Path relative to /assets (e.g. "images/logo.png").
 * @return string
 */
function vls_asset( $path ) {
	return esc_url( get_template_directory_uri() . '/assets/' . ltrim( $path, '/' ) );
}

/**
 * Theme setup.
 */
function vls_setup() {
	load_theme_textdomain( 'vertex-line-solutions', get_template_directory() . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 60,
		'width'       => 200,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );

	// WooCommerce — the original site is a WooCommerce shop, so declare support.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'vertex-line-solutions' ),
		'footer'  => __( 'Footer Menu', 'vertex-line-solutions' ),
		'mobile'  => __( 'Mobile Drawer Menu', 'vertex-line-solutions' ),
	) );
}
add_action( 'after_setup_theme', 'vls_setup' );

/**
 * Enqueue styles and scripts.
 */
function vls_assets() {
	// Google Fonts — Kanit (headings) + Roboto (body).
	wp_enqueue_style(
		'vls-fonts',
		'https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;600&family=Roboto:wght@400;500&display=swap',
		array(),
		null
	);

	// Main design stylesheet.
	wp_enqueue_style(
		'vls-main',
		get_template_directory_uri() . '/assets/css/style.css',
		array( 'vls-fonts' ),
		VLS_VERSION
	);

	// Required WordPress root stylesheet (theme header).
	wp_enqueue_style(
		'vls-style',
		get_stylesheet_uri(),
		array( 'vls-main' ),
		VLS_VERSION
	);

	// Front-end interactions (hero slider, drawer, marquee, etc.).
	wp_enqueue_script(
		'vls-main',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		VLS_VERSION,
		true
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'vls_assets' );

/**
 * Add preconnect hints for Google Fonts.
 */
function vls_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array( 'href' => 'https://fonts.gstatic.com', 'crossorigin' );
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'vls_resource_hints', 10, 2 );

/**
 * Register widget areas (footer columns).
 */
function vls_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Footer — Column', 'vertex-line-solutions' ),
		'id'            => 'footer-1',
		'description'   => __( 'Optional footer widget column.', 'vertex-line-solutions' ),
		'before_widget' => '<div class="footer-col %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4>',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'vls_widgets_init' );

/**
 * Trim the default excerpt length and "read more" marker.
 */
function vls_excerpt_length( $length ) {
	return 24;
}
add_filter( 'excerpt_length', 'vls_excerpt_length' );

function vls_excerpt_more( $more ) {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'vls_excerpt_more' );

/**
 * Load Customizer settings and (when active) WooCommerce integration.
 */
require get_template_directory() . '/inc/customizer.php';

if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

/**
 * Fallback primary navigation — shown when no "primary" menu is assigned,
 * so the header looks complete out of the box. Mirrors the launch design.
 */
function vls_primary_fallback() {
	$cats = array(
		'/product-category/chemicals-paints-and-sealants/'      => __( 'Chemicals, Paints & Sealants', 'vertex-line-solutions' ),
		'/product-category/construction-and-nfrastructure/'     => __( 'Construction & Infrastructure', 'vertex-line-solutions' ),
		'/product-category/electrical-and-power-solution/'      => __( 'Electrical & Power Solution', 'vertex-line-solutions' ),
		'/product-category/industrial-tools-and-equipments/'    => __( 'Industrial Tools & Equipments', 'vertex-line-solutions' ),
		'/product-category/roads-and-safety-management/'        => __( 'Roads & Safety Management', 'vertex-line-solutions' ),
		'/product-category/ppe-suppliers-jubail-saudi-arabia/'  => __( 'Safety & PPE products', 'vertex-line-solutions' ),
		'/products/'                                            => __( 'All Products', 'vertex-line-solutions' ),
		'/brands/'                                              => __( 'Brands', 'vertex-line-solutions' ),
		'/partners/'                                            => __( 'Partners', 'vertex-line-solutions' ),
	);

	echo '<ul class="main-nav">';
	printf( '<li><a href="%s" style="color:var(--accent)">%s</a></li>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'vertex-line-solutions' ) );
	printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( '/about-us/' ) ), esc_html__( 'About Us', 'vertex-line-solutions' ) );

	echo '<li class="has-sub">';
	printf(
		'<a href="%s">%s <svg class="caret" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg></a>',
		esc_url( home_url( '/products/' ) ),
		esc_html__( 'Products', 'vertex-line-solutions' )
	);
	echo '<ul class="submenu">';
	foreach ( $cats as $path => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( $path ) ), esc_html( $label ) );
	}
	echo '</ul></li>';
	echo '</ul>';
}

/**
 * Fallback footer/drawer link list.
 *
 * @param array $items Map of path => label.
 */
function vls_link_list( $items ) {
	echo '<ul>';
	foreach ( $items as $path => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( home_url( $path ) ), esc_html( $label ) );
	}
	echo '</ul>';
}
