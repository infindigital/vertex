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
 * Resolve a path like "/about-us/" to the real page's permalink when a page
 * with that slug exists; otherwise return the path under home_url(). This keeps
 * the built-in links pointing at the visitor's actual pages.
 *
 * @param string $path e.g. "/about-us/" or "/".
 * @return string
 */
function vls_resolve_url( $path ) {
	$slug = trim( (string) $path, '/' );
	if ( '' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	// WooCommerce shop handles /products/ or /shop/ when no such page exists.
	if ( in_array( $slug, array( 'products', 'shop' ), true ) && function_exists( 'wc_get_page_id' ) ) {
		$shop = wc_get_page_id( 'shop' );
		if ( $shop > 0 ) {
			return get_permalink( $shop );
		}
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * Fallback primary navigation — shown when no "primary" menu is assigned.
 * Builds from the site's REAL published pages (and WooCommerce product
 * categories) so every link points at content that exists. Assign a menu at
 * Appearance → Menus → "Primary Menu" to control this fully.
 */
function vls_primary_fallback() {
	echo '<ul class="main-nav">';

	// Home.
	printf(
		'<li class="%s"><a href="%s"%s>%s</a></li>',
		is_front_page() ? 'current-menu-item' : '',
		esc_url( home_url( '/' ) ),
		is_front_page() ? ' style="color:var(--accent)"' : '',
		esc_html__( 'Home', 'vertex-line-solutions' )
	);

	$woo       = class_exists( 'WooCommerce' );
	$front_id  = (int) get_option( 'page_on_front' );
	$skip_ids  = $front_id ? array( $front_id ) : array();

	// Real top-level published pages (tidy cap for the bar).
	$pages = get_pages( array(
		'parent'      => 0,
		'sort_column' => 'menu_order,post_title',
		'number'      => 8,
		'exclude'     => implode( ',', $skip_ids ),
	) );

	foreach ( $pages as $p ) {
		// If WooCommerce is active, let the Products dropdown below own the shop link.
		if ( $woo && in_array( strtolower( $p->post_title ), array( 'products', 'shop', 'store' ), true ) ) {
			continue;
		}
		printf(
			'<li class="%s"><a href="%s">%s</a></li>',
			is_page( $p->ID ) ? 'current-menu-item' : '',
			esc_url( get_permalink( $p ) ),
			esc_html( $p->post_title )
		);
	}

	// Products dropdown from real WooCommerce product categories.
	if ( $woo ) {
		$shop_url = function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0
			? get_permalink( wc_get_page_id( 'shop' ) )
			: home_url( '/shop/' );
		echo '<li class="has-sub">';
		printf(
			'<a href="%s">%s <svg class="caret" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="6 9 12 15 18 9"/></svg></a>',
			esc_url( $shop_url ),
			esc_html__( 'Products', 'vertex-line-solutions' )
		);
		$terms = get_terms( array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => false,
			'number'     => 12,
			'parent'     => 0,
		) );
		if ( ! is_wp_error( $terms ) && $terms ) {
			echo '<ul class="submenu">';
			foreach ( $terms as $t ) {
				printf( '<li><a href="%s">%s</a></li>', esc_url( get_term_link( $t ) ), esc_html( $t->name ) );
			}
			echo '</ul>';
		}
		echo '</li>';
	}

	echo '</ul>';
}

/**
 * Fallback footer/drawer link list — resolves each path to a real page.
 *
 * @param array $items Map of path => label.
 */
function vls_link_list( $items ) {
	echo '<ul>';
	foreach ( $items as $path => $label ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( vls_resolve_url( $path ) ), esc_html( $label ) );
	}
	echo '</ul>';
}
