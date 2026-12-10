<?php
/**
 * Footer: site footer, floating buttons, mobile drawer and wp_footer.
 *
 * @package Vertex_Line_Solutions
 */

$vls_uae       = vls_opt( 'vls_phone_uae', '+971 521535979' );
$vls_ksa       = vls_opt( 'vls_phone_ksa', '+966 581249030' );
$vls_email     = vls_opt( 'vls_email', 'sales@vertexlinesolutions.com' );
$vls_whatsapp  = vls_tel( vls_opt( 'vls_whatsapp', '971521535979' ) );
$vls_wa_link   = 'https://api.whatsapp.com/send?phone=' . rawurlencode( $vls_whatsapp ) . '&text=' . rawurlencode( "Hello, I'm interested in your safety products and would like more information." );
$vls_facebook  = vls_opt( 'vls_facebook', 'https://facebook.com/vertexlinesolutions' );
$vls_instagram = vls_opt( 'vls_instagram', 'https://www.instagram.com/vertexlinesolutions/' );
$vls_linkedin  = vls_opt( 'vls_linkedin', 'https://www.linkedin.com/company/vertex-line-solutions/' );
?>
<footer class="site-footer"><div class="container">
  <div class="footer-grid">
    <div class="footer-brand">
      <?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
        <img src="<?php echo vls_asset( 'images/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
      <?php endif; ?>
      <p><a href="tel:<?php echo esc_attr( vls_tel( $vls_uae ) ); ?>"><?php echo esc_html( $vls_uae ); ?></a></p>
      <p><a href="mailto:<?php echo esc_attr( $vls_email ); ?>"><?php echo esc_html( $vls_email ); ?></a></p>
      <div class="social">
        <?php if ( $vls_facebook ) : ?><a href="<?php echo esc_url( $vls_facebook ); ?>" aria-label="Facebook" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M14 9h3V6h-3c-2.2 0-4 1.8-4 4v2H7v3h3v7h3v-7h3l1-3h-4v-2c0-.6.4-1 1-1z"/></svg></a><?php endif; ?>
        <?php if ( $vls_instagram ) : ?><a href="<?php echo esc_url( $vls_instagram ); ?>" aria-label="Instagram" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1.2" fill="currentColor" stroke="none"/></svg></a><?php endif; ?>
        <?php if ( $vls_linkedin ) : ?><a href="<?php echo esc_url( $vls_linkedin ); ?>" aria-label="LinkedIn" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M6.5 8A1.5 1.5 0 1 0 6.5 5a1.5 1.5 0 0 0 0 3zM5 9.5h3V19H5zM10 9.5h2.9v1.3c.4-.7 1.4-1.5 2.9-1.5 3.1 0 3.2 2 3.2 4.6V19h-3v-4.3c0-1 0-2.3-1.4-2.3s-1.6 1.1-1.6 2.2V19h-3z"/></svg></a><?php endif; ?>
        <a href="<?php echo esc_url( $vls_wa_link ); ?>" aria-label="WhatsApp" target="_blank" rel="noopener"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.8 4.9-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.2 1.1-1.7 1.2-.5.1-1 .1-1.6-.1-.4-.1-.9-.3-1.5-.6-2.6-1.1-4.3-3.8-4.4-4-.1-.2-1-1.4-1-2.6s.6-1.8.9-2.1c.2-.2.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 1.9c.1.1.1.3 0 .5l-.4.6c-.2.2-.3.4-.1.7.5.9 1.1 1.5 1.9 2 .3.2.5.1.7-.1l.6-.7c.2-.2.4-.2.6-.1l1.8.9c.2.1.4.2.4.3.1.1.1.6-.1 1.1z"/></svg></a>
      </div>
    </div>
    <div class="footer-col"><h4><?php esc_html_e( 'Quick Links', 'vertex-line-solutions' ); ?></h4><?php
      vls_link_list( array(
        '/'            => __( 'Home', 'vertex-line-solutions' ),
        '/about-us/'   => __( 'About Us', 'vertex-line-solutions' ),
        '/products/'   => __( 'Products', 'vertex-line-solutions' ),
        '/contact-us/' => __( 'Contact Us', 'vertex-line-solutions' ),
      ) );
    ?></div>
    <div class="footer-col"><h4><?php esc_html_e( 'Quick Links', 'vertex-line-solutions' ); ?></h4><?php
      vls_link_list( array(
        '/terms-of-use/'   => __( 'Terms Of Use', 'vertex-line-solutions' ),
        '/faq/'            => __( 'FAQ', 'vertex-line-solutions' ),
        '/store-location/' => __( 'Store Location', 'vertex-line-solutions' ),
        '/our-stores/'     => __( 'Our Stores', 'vertex-line-solutions' ),
      ) );
    ?></div>
    <div class="footer-col footer-find"><h4><?php esc_html_e( 'Find Us', 'vertex-line-solutions' ); ?></h4>
      <p><?php esc_html_e( 'Find a location nearest you to reduce shipping costs and make shopping easier.', 'vertex-line-solutions' ); ?> <a href="https://maps.google.com/?q=Vertex+Line+Solutions" target="_blank" rel="noopener" style="color:var(--accent)"><?php esc_html_e( 'Show on google maps.', 'vertex-line-solutions' ); ?></a></p>
      <div class="ph"><strong>UAE :</strong> <a href="tel:<?php echo esc_attr( vls_tel( $vls_uae ) ); ?>"><?php echo esc_html( $vls_uae ); ?></a></div>
      <div class="ph"><strong>KSA :</strong> <a href="tel:<?php echo esc_attr( vls_tel( $vls_ksa ) ); ?>"><?php echo esc_html( $vls_ksa ); ?></a></div>
    </div>
  </div>
  <div class="footer-bottom"><?php printf( esc_html__( '© %1$s %2$s', 'vertex-line-solutions' ), esc_html( date_i18n( 'Y' ) ), esc_html( vls_opt( 'vls_footer_copyright', __( 'Waiz Enterprise. All rights reserved.', 'vertex-line-solutions' ) ) ) ); ?></div>
</div></footer>

<a class="wa-float" href="<?php echo esc_url( $vls_wa_link ); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp"><svg viewBox="0 0 24 24" fill="#fff"><path d="M12 2a10 10 0 0 0-8.6 15l-1.3 4.8 4.9-1.3A10 10 0 1 0 12 2zm5.3 14.1c-.2.6-1.2 1.1-1.7 1.2-.5.1-1 .1-1.6-.1-.4-.1-.9-.3-1.5-.6-2.6-1.1-4.3-3.8-4.4-4-.1-.2-1-1.4-1-2.6s.6-1.8.9-2.1c.2-.2.5-.3.7-.3h.5c.2 0 .4 0 .6.5l.8 1.9c.1.1.1.3 0 .5l-.4.6c-.2.2-.3.4-.1.7.5.9 1.1 1.5 1.9 2 .3.2.5.1.7-.1l.6-.7c.2-.2.4-.2.6-.1l1.8.9c.2.1.4.2.4.3.1.1.1.6-.1 1.1z"/></svg></a>
<button class="to-top" id="toTop" aria-label="<?php esc_attr_e( 'Back to top', 'vertex-line-solutions' ); ?>"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="18 15 12 9 6 15"/></svg></button>

<div class="drawer-backdrop" id="drawerBackdrop"></div>
<aside class="drawer" id="drawer">
  <div class="drawer__head">
    <?php if ( has_custom_logo() ) : the_custom_logo(); else : ?>
      <img src="<?php echo vls_asset( 'images/logo.png' ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
    <?php endif; ?>
    <button class="drawer__close" id="drawerClose" aria-label="<?php esc_attr_e( 'Close menu', 'vertex-line-solutions' ); ?>">&times;</button>
  </div>
  <form class="drawer-search" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>"><svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg><input type="text" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( "I'm looking for...", 'vertex-line-solutions' ); ?>"></form>
  <nav aria-label="<?php esc_attr_e( 'Mobile', 'vertex-line-solutions' ); ?>">
    <?php
    if ( has_nav_menu( 'mobile' ) ) {
      wp_nav_menu( array(
        'theme_location' => 'mobile',
        'container'      => false,
        'items_wrap'     => '%3$s',
        'depth'          => 1,
        'link_before'    => '',
      ) );
    } else {
      // Build from the site's real pages so every link points at content that exists.
      printf( '<a href="%s" data-close>%s</a>', esc_url( home_url( '/' ) ), esc_html__( 'Home', 'vertex-line-solutions' ) );
      $front_id = (int) get_option( 'page_on_front' );
      $mobile_pages = get_pages( array(
        'parent'      => 0,
        'sort_column' => 'menu_order,post_title',
        'number'      => 10,
        'exclude'     => $front_id ? (string) $front_id : '',
      ) );
      foreach ( $mobile_pages as $mp ) {
        printf( '<a href="%s" data-close>%s</a>', esc_url( get_permalink( $mp ) ), esc_html( $mp->post_title ) );
      }
      if ( class_exists( 'WooCommerce' ) && function_exists( 'wc_get_page_id' ) && wc_get_page_id( 'shop' ) > 0 ) {
        printf( '<a href="%s" data-close>%s</a>', esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ), esc_html__( 'Products', 'vertex-line-solutions' ) );
      }
      printf( '<a href="tel:%s" data-close>%s</a>', esc_attr( vls_tel( $vls_uae ) ), esc_html( $vls_uae ) );
    }
    ?>
  </nav>
</aside>

<?php wp_footer(); ?>
</body>
</html>
