<?php
/**
 * 404 — page not found.
 *
 * @package Vertex_Line_Solutions
 */

get_header();
?>
<section class="section"><div class="container" style="text-align:center">
  <div class="sec-head">
    <h2><?php esc_html_e( '404 — Page Not Found', 'vertex-line-solutions' ); ?></h2>
    <p><?php esc_html_e( 'The page you are looking for could not be found. It may have been moved or no longer exists.', 'vertex-line-solutions' ); ?></p>
  </div>
  <?php get_search_form(); ?>
  <p style="margin-top:28px"><a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to Home', 'vertex-line-solutions' ); ?></a></p>
</div></section>
<?php
get_footer();
