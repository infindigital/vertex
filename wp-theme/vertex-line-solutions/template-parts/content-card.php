<?php
/**
 * A blog card used in post listings.
 *
 * @package Vertex_Line_Solutions
 */

$thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : get_template_directory_uri() . '/assets/images/blog-1.png';
?>
<article <?php post_class( 'blog-card' ); ?>>
  <a href="<?php the_permalink(); ?>" class="blog-card__media">
    <img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>">
    <span class="blog-card__tag"><?php echo esc_html( strtoupper( get_post_type() === 'post' ? __( 'Blog', 'vertex-line-solutions' ) : get_post_type() ) ); ?></span>
  </a>
  <div class="blog-card__body">
    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
    <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '&hellip;' ) ); ?></p>
    <a class="blog-card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'READ MORE', 'vertex-line-solutions' ); ?> &raquo;</a>
    <div class="blog-card__meta"><span><?php the_author(); ?></span><span class="dot"></span><span><?php echo esc_html( get_the_date() ); ?></span></div>
  </div>
</article>
