<?php
/**
 * WooCommerce integration — wraps shop/archive/product output in the site's
 * section container and tunes the loop to match the theme design.
 * WooCommerce's own templates stay in place (so updates are safe); this file
 * only adjusts wrappers, columns and hooks.
 *
 * @package Vertex_Line_Solutions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Replace WooCommerce's default content wrappers with the theme's section/container.
 */
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );

function vls_woo_wrapper_start() {
	echo '<section class="section woo-section"><div class="container">';
}
add_action( 'woocommerce_before_main_content', 'vls_woo_wrapper_start', 10 );

function vls_woo_wrapper_end() {
	echo '</div></section>';
}
add_action( 'woocommerce_after_main_content', 'vls_woo_wrapper_end', 10 );

/**
 * Remove the default shop sidebar for a full-width grid (matches the homepage
 * product section). Comment this out to restore the sidebar.
 */
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );

/**
 * Products per row and per page.
 */
add_filter( 'loop_shop_columns', function () {
	return 4;
} );

add_filter( 'loop_shop_per_page', function () {
	return 12;
} );

/**
 * Related / up-sell columns.
 */
add_filter( 'woocommerce_output_related_products_args', function ( $args ) {
	$args['posts_per_page'] = 4;
	$args['columns']        = 4;
	return $args;
} );

/**
 * Give the shop page a heading that matches the theme's section headers.
 */
function vls_woo_shop_header() {
	if ( is_shop() || is_product_category() || is_product_tag() ) {
		echo '<div class="sec-head">';
		woocommerce_page_title();
		echo '</div>';
	}
}
add_action( 'woocommerce_before_main_content', 'vls_woo_shop_header', 20 );
// Avoid the duplicate default page title inside the loop.
add_filter( 'woocommerce_show_page_title', '__return_false' );

/**
 * Enqueue the WooCommerce skin only when WooCommerce is active.
 */
function vls_woo_styles() {
	wp_enqueue_style(
		'vls-woocommerce',
		get_template_directory_uri() . '/assets/css/woocommerce.css',
		array( 'vls-main' ),
		VLS_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'vls_woo_styles', 20 );
