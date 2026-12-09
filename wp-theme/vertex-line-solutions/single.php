<?php
/**
 * Single post template.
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
    <article <?php post_class( 'single-article' ); ?>>
      <div class="sec-head">
        <h1 class="page-title"><?php the_title(); ?></h1>
        <p class="single-meta"><span><?php the_author(); ?></span> &middot; <span><?php echo esc_html( get_the_date() ); ?></span></p>
      </div>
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
      <?php if ( has_category() || has_tag() ) : ?>
        <div class="entry-taxonomy">
          <?php the_category( ', ' ); ?>
          <?php the_tags( ' · ', ' · ' ); ?>
        </div>
      <?php endif; ?>
      <div class="post-nav">
        <?php previous_post_link( '<span class="prev">%link</span>', '&laquo; %title' ); ?>
        <?php next_post_link( '<span class="next">%link</span>', '%title &raquo;' ); ?>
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
