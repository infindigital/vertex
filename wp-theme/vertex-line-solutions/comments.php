<?php
/**
 * Comments area.
 *
 * @package Vertex_Line_Solutions
 */

if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="comments-area">
  <?php if ( have_comments() ) : ?>
    <h3 class="comments-title">
      <?php
      $vls_count = get_comments_number();
      printf(
        esc_html( _n( '%s Comment', '%s Comments', $vls_count, 'vertex-line-solutions' ) ),
        number_format_i18n( $vls_count )
      );
      ?>
    </h3>
    <ol class="comment-list">
      <?php
      wp_list_comments( array(
        'style'      => 'ol',
        'short_ping' => true,
        'avatar_size' => 48,
      ) );
      ?>
    </ol>
    <?php
    the_comments_pagination( array(
      'prev_text' => esc_html__( '« Previous', 'vertex-line-solutions' ),
      'next_text' => esc_html__( 'Next »', 'vertex-line-solutions' ),
    ) );
    ?>
  <?php endif; ?>

  <?php
  if ( ! comments_open() && get_comments_number() && post_type_supports( get_post_type(), 'comments' ) ) :
    ?>
    <p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'vertex-line-solutions' ); ?></p>
  <?php endif; ?>

  <?php comment_form(); ?>
</div>
