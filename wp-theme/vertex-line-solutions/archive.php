<?php
/**
 * Archive template (categories, tags, dates, authors).
 *
 * @package Vertex_Line_Solutions
 */

get_header();
?>
<section class="section"><div class="container">
  <div class="sec-head">
    <h2><?php the_archive_title(); ?></h2>
    <?php the_archive_description( '<p>', '</p>' ); ?>
  </div>

  <?php if ( have_posts() ) : ?>
    <div class="blog-grid">
      <?php
      while ( have_posts() ) :
        the_post();
        get_template_part( 'template-parts/content', 'card' );
      endwhile;
      ?>
    </div>
    <div class="pagination-wrap">
      <?php
      the_posts_pagination( array(
        'mid_size'  => 2,
        'prev_text' => esc_html__( '« Prev', 'vertex-line-solutions' ),
        'next_text' => esc_html__( 'Next »', 'vertex-line-solutions' ),
      ) );
      ?>
    </div>
  <?php else : ?>
    <p class="no-posts"><?php esc_html_e( 'Nothing found in this archive.', 'vertex-line-solutions' ); ?></p>
  <?php endif; ?>
</div></section>
<?php
get_footer();
