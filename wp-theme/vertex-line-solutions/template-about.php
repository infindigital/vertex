<?php
/**
 * Template Name: About Us
 *
 * Reproduces the designed About Us page. Create a Page (e.g. titled "About Us",
 * slug "about-us"), then set Page Attributes → Template → "About Us".
 *
 * @package Vertex_Line_Solutions
 */

get_header();

while ( have_posts() ) :
	the_post();

	$about_img = has_post_thumbnail()
		? get_the_post_thumbnail_url( get_the_ID(), 'large' )
		: vls_asset( 'images/pages/about-us.png' );
	?>

	<section class="page-hero"><div class="container">
		<h1><?php the_title(); ?></h1>
		<div class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'vertex-line-solutions' ); ?></a><span class="sep">/</span> <span class="current"><?php the_title(); ?></span></div>
	</div></section>

	<section class="section"><div class="container"><div class="split">
		<div>
			<h6 style="color:var(--accent);text-transform:uppercase;letter-spacing:1.5px;font-size:13px"><?php esc_html_e( 'About Vertex Line Solutions', 'vertex-line-solutions' ); ?></h6>

			<?php if ( trim( get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
				<div class="entry-content"><?php the_content(); ?></div>
			<?php else : ?>
				<h2 style="font-size:34px"><?php esc_html_e( 'We provide high-quality safety products.', 'vertex-line-solutions' ); ?></h2>
				<p style="font-size:15.5px;line-height:1.8;color:var(--text)"><?php esc_html_e( 'Vertex Line Solutions, powered by Waiz Enterprise, is dedicated to supplying durable, certified, and dependable safety and industrial products. We help businesses across the UAE and Saudi Arabia maintain safe, efficient, and compliant workplaces through reliable sourcing and trusted service.', 'vertex-line-solutions' ); ?></p>
				<p style="font-size:15.5px;line-height:1.8;color:var(--text)"><?php esc_html_e( 'From PPE and industrial tools to chemicals, electrical, and construction supplies, we deliver quality products backed by expert guidance and fast, reliable delivery.', 'vertex-line-solutions' ); ?></p>
			<?php endif; ?>

			<a class="btn" href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>"><?php esc_html_e( 'Get in Touch', 'vertex-line-solutions' ); ?></a>
		</div>
		<div><img src="<?php echo esc_url( $about_img ); ?>" alt="<?php echo esc_attr( get_the_title() ); ?>"></div>
	</div></div></section>

	<section class="section" id="commitment"><div class="container">
		<div class="sec-head"><h2><?php esc_html_e( 'Our Commitment', 'vertex-line-solutions' ); ?></h2><p><?php esc_html_e( 'Our products are designed for everyone, environmentally friendly.', 'vertex-line-solutions' ); ?></p></div>
		<div class="commit-grid">
			<div class="commit"><svg class="commit__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M11 21c-4-1-8-4-8-10 4 0 7 1 8 5 1-4 4-5 8-5 0 6-4 9-8 10z"/><path d="M11 21v-6"/></svg><h3><?php esc_html_e( 'Trusted Safety Solutions', 'vertex-line-solutions' ); ?></h3><p><?php esc_html_e( 'Get access to certified PPE and industrial tools trusted by professionals across multiple sectors.', 'vertex-line-solutions' ); ?></p></div>
			<div class="commit"><svg class="commit__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="M15 9a3 3 0 0 0-3-2c-1.7 0-3 1-3 2.4 0 3 6 1.6 6 4.6 0 1.5-1.4 2.5-3 2.5a3 3 0 0 1-3-2"/><path d="M12 6v1.5M12 16.5V18"/></svg><h3><?php esc_html_e( 'Competative Pricing', 'vertex-line-solutions' ); ?></h3><p><?php esc_html_e( 'We offer high-quality products at affordable rates, ideal for businesses of all sizes.', 'vertex-line-solutions' ); ?></p></div>
			<div class="commit"><svg class="commit__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 3h13v11H1z"/><path d="M14 7h4l3 3v4h-7z"/><circle cx="5.5" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/></svg><h3><?php esc_html_e( 'Fast &amp; Reliable Delivery', 'vertex-line-solutions' ); ?></h3><p><?php esc_html_e( 'Enjoy quick, hassle-free delivery across the UAE with guaranteed product quality.', 'vertex-line-solutions' ); ?></p></div>
		</div></div></section>

	<section class="section" style="background:var(--bg-soft)"><div class="container">
		<div class="sec-head"><h2><?php esc_html_e( 'Reliable Solutions for Every Workplace', 'vertex-line-solutions' ); ?></h2><p><?php esc_html_e( 'Why choose us', 'vertex-line-solutions' ); ?></p></div>
		<div class="duo">
			<div class="card"><h5><?php esc_html_e( 'Our Vision', 'vertex-line-solutions' ); ?></h5><p><?php esc_html_e( 'To become the most trusted safety and industrial products partner across the region — known for quality, reliability, and dependable service.', 'vertex-line-solutions' ); ?></p></div>
			<div class="card"><h5><?php esc_html_e( 'Our Mission', 'vertex-line-solutions' ); ?></h5><p><?php esc_html_e( 'To supply certified, high-quality safety equipment and industrial products that protect workers and keep businesses running safely and efficiently.', 'vertex-line-solutions' ); ?></p></div>
		</div></div></section>

	<?php
	$partners = array(
		array( 'pages/saudi-aramco.png', 'Saudi Aramco' ),
		array( 'pages/Adnoc-logo.webp', 'ADNOC' ),
		array( 'pages/dulsco.png', 'Dulsco' ),
		array( 'pages/arvento-edge.png', 'Arvento Edge' ),
		array( 'pages/medegemea.png', 'MedEdge' ),
		array( 'pages/neom.png', 'NEOM' ),
	);
	?>
	<section class="section partners"><div class="container"><div class="sec-head" style="max-width:900px"><h2><?php esc_html_e( 'Our Trusted Partners', 'vertex-line-solutions' ); ?></h2></div><div class="partner-row">
		<?php foreach ( $partners as $pt ) : ?><img src="<?php echo vls_asset( 'images/' . $pt[0] ); ?>" alt="<?php echo esc_attr( $pt[1] ); ?>"><?php endforeach; ?>
	</div></div></section>

	<?php
endwhile;

get_footer();
