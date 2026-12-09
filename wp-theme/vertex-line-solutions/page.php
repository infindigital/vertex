<?php
/**
 * Generic page template.
 *
 * @package Vertex_Line_Solutions
 */

get_header();
?>
<section class="section"><div class="container">
  <?php
  while ( have_posts() ) :
    the_post();
    ?>
    <article <?php post_class( 'page-article' ); ?>>
      <div class="sec-head"><h1 class="page-title"><?php the_title(); ?></h1></div>
      <?php if ( has_post_thumbnail() ) : ?>
        <div class="page-thumb"><?php the_post_thumbnail( 'large' ); ?></div>
      <?php endif; ?>
      <div class="entry-content">
        <?php the_content(); ?>
        <?php
        wp_link_pages( array(
          'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'vertex-line-solutions' ),
          'after'  => '</div>',
        ) );
        ?>
      </div>
    </article>
    <?php
    if ( comments_open() || get_comments_number() ) {
      comments_template();
    }
  endwhile;
  ?>
</div></section>
<?php
get_footer();
