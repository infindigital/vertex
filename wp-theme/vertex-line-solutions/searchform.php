<?php
/**
 * Search form.
 *
 * @package Vertex_Line_Solutions
 */
?>
<form class="search search--block" role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>">
  <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
  <label class="screen-reader-text" for="vls-s"><?php esc_html_e( 'Search for:', 'vertex-line-solutions' ); ?></label>
  <input id="vls-s" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( "I'm looking for...", 'vertex-line-solutions' ); ?>">
  <button type="submit" class="btn"><?php esc_html_e( 'Search', 'vertex-line-solutions' ); ?></button>
</form>
