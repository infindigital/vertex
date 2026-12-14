<?php
/**
 * Header: opening document, top bar and site header.
 *
 * @package Vertex_Line_Solutions
 */

?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<?php
$vls_uae = vls_opt( 'vls_phone_uae', '+971 521535979' );
$vls_ksa = vls_opt( 'vls_phone_ksa', '+966 581249030' );
?>
<?php if ( vls_opt( 'vls_show_topbar', false ) ) : ?>
<div class="topbar"><div class="container">
  <span><?php echo esc_html( vls_opt( 'vls_topbar_text', __( 'Delivering Reliable, Certified Solutions for a Safer Workplace', 'vertex-line-solutions' ) ) ); ?></span>
  <div class="topbar__right"><a href="tel:<?php echo esc_attr( vls_tel( $vls_uae ) ); ?>">UAE: <?php echo esc_html( $vls_uae ); ?></a><a href="tel:<?php echo esc_attr( vls_tel( $vls_ksa ) ); ?>">KSA: <?php echo esc_html( $vls_ksa ); ?></a></div>
</div></div>
<?php endif; ?>

<header class="site-header"><div class="container"><div class="header-inner">
  <div class="header-left">
    <button class="burger" aria-label="<?php esc_attr_e( 'Open menu', 'vertex-line-solutions' ); ?>" id="burger"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
    <form class="search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg><input type="text" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( "I'm looking for...", 'vertex-line-solutions' ); ?>"></form>
    <nav aria-label="<?php esc_attr_e( 'Primary', 'vertex-line-solutions' ); ?>">
      <?php
      wp_nav_menu( array(
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => 'main-nav',
        'fallback_cb'    => 'vls_primary_fallback',
        'depth'          => 2,
      ) );
      ?>
    </nav>
  </div>
  <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
    <?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
      <img src="<?php echo vls_asset( 'images/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
    <?php endif; ?>
  </a>
  <div class="header-right">
    <a class="header-link" href="<?php echo esc_url( vls_resolve_url( '/blog/' ) ); ?>"><?php esc_html_e( 'Blogs & Insights', 'vertex-line-solutions' ); ?></a>
    <a class="header-link" href="<?php echo esc_url( vls_resolve_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Contact Us', 'vertex-line-solutions' ); ?></a>
    <a class="phone-btn" href="tel:<?php echo esc_attr( vls_tel( $vls_uae ) ); ?>"><svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M20 15.5c-1.25 0-2.45-.2-3.57-.57a1 1 0 0 0-1.02.24l-2.2 2.2a15.07 15.07 0 0 1-6.6-6.6l2.2-2.2a1 1 0 0 0 .25-1.02A11.36 11.36 0 0 1 8.5 4a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1 17 17 0 0 0 17 17 1 1 0 0 0 1-1v-3.5a1 1 0 0 0-1-1z"/></svg> <?php echo esc_html( $vls_uae ); ?></a>
  </div>
</div></div></header>
