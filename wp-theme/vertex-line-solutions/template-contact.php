<?php
/**
 * Template Name: Contact Us
 *
 * Reproduces the designed Contact Us page. Create a Page (e.g. titled "Contact Us",
 * slug "contact-us"), then set Page Attributes → Template → "Contact Us".
 *
 * Phone numbers, email and the contact form come from Appearance → Customize →
 * Vertex Theme Options (Top Bar & Contact / Footer & Forms). To use a real form
 * plugin (Contact Form 7, WPForms, …) paste its shortcode in the "Contact form
 * shortcode" setting and it replaces the built-in demo form here too.
 *
 * @package Vertex_Line_Solutions
 */

get_header();

$vls_uae   = vls_opt( 'vls_phone_uae', '+971 521535979' );
$vls_ksa   = vls_opt( 'vls_phone_ksa', '+966 581249030' );
$vls_email = vls_opt( 'vls_email', 'sales@vertexlinesolutions.com' );

while ( have_posts() ) :
	the_post();
	?>

	<section class="page-hero"><div class="container">
		<h1><?php the_title(); ?></h1>
		<div class="breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'vertex-line-solutions' ); ?></a><span class="sep">/</span> <span class="current"><?php the_title(); ?></span></div>
	</div></section>

	<section class="section"><div class="container">

		<?php // Optional intro text typed in the page body. ?>
		<?php if ( trim( get_post_field( 'post_content', get_the_ID() ) ) ) : ?>
			<div class="entry-content" style="max-width:820px;margin:0 auto 40px;text-align:center"><?php the_content(); ?></div>
		<?php endif; ?>

		<div class="contact-cards">
			<div class="contact-card">
				<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M20 15.5c-1.25 0-2.45-.2-3.57-.57a1 1 0 0 0-1.02.24l-2.2 2.2a15.07 15.07 0 0 1-6.6-6.6l2.2-2.2a1 1 0 0 0 .25-1.02A11.36 11.36 0 0 1 8.5 4a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1 17 17 0 0 0 17 17 1 1 0 0 0 1-1v-3.5a1 1 0 0 0-1-1z"/></svg>
				<h5><?php esc_html_e( 'Phone No:', 'vertex-line-solutions' ); ?></h5>
				<p><a href="tel:<?php echo esc_attr( vls_tel( $vls_uae ) ); ?>"><?php echo esc_html( $vls_uae ); ?></a>
				<a href="tel:<?php echo esc_attr( vls_tel( $vls_ksa ) ); ?>"><?php echo esc_html( $vls_ksa ); ?></a></p>
			</div>
			<div class="contact-card">
				<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><polyline points="3 7 12 13 21 7"/></svg>
				<h5><?php esc_html_e( 'Email:', 'vertex-line-solutions' ); ?></h5>
				<p><a href="mailto:<?php echo esc_attr( $vls_email ); ?>"><?php echo esc_html( $vls_email ); ?></a></p>
			</div>
			<div class="contact-card">
				<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg>
				<h5><?php esc_html_e( 'Address:', 'vertex-line-solutions' ); ?></h5>
				<p><?php echo nl2br( esc_html__( "Jabal Street, Al Merqab District\nAl Jubail 35514, Eastern Province\nKingdom of Saudi Arabia", 'vertex-line-solutions' ) ); ?></p>
			</div>
		</div>

		<div class="contact-grid">
			<div><h2 class="block-title"><?php esc_html_e( 'Locate US', 'vertex-line-solutions' ); ?></h2>
				<div class="map-wrap"><iframe title="<?php esc_attr_e( 'Map', 'vertex-line-solutions' ); ?>" src="https://maps.google.com/maps?q=Al%20Jubail%2C%20Saudi%20Arabia&z=12&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
			</div>
			<div><h2 class="block-title"><?php esc_html_e( 'Support Customer', 'vertex-line-solutions' ); ?></h2>
				<?php
				// Use a shortcode form (Contact Form 7, WPForms, etc.) if one is set in Customizer → fallback to the built-in demo form.
				$contact_shortcode = get_theme_mod( 'vls_contact_shortcode', '' );
				if ( $contact_shortcode ) {
					echo do_shortcode( $contact_shortcode );
				} else {
					?>
					<form class="contact-form" id="contactForm" novalidate>
						<div class="row"><div class="field"><label for="cname"><?php esc_html_e( 'Name', 'vertex-line-solutions' ); ?></label><input id="cname" type="text" placeholder="<?php esc_attr_e( 'Name', 'vertex-line-solutions' ); ?>"></div><div class="field"><label for="cemail"><?php esc_html_e( 'Email', 'vertex-line-solutions' ); ?></label><input id="cemail" type="email" placeholder="<?php esc_attr_e( 'Email', 'vertex-line-solutions' ); ?>"></div></div>
						<div class="field"><label for="cmsg"><?php esc_html_e( 'Message', 'vertex-line-solutions' ); ?></label><textarea id="cmsg" placeholder="<?php esc_attr_e( 'Enter please your message', 'vertex-line-solutions' ); ?>"></textarea></div>
						<button class="btn" type="submit"><?php esc_html_e( 'Send', 'vertex-line-solutions' ); ?></button><div class="form-note ok" id="formNote" hidden></div>
					</form>
					<?php
				}
				?>
			</div>
		</div>

	</div></section>

	<?php
endwhile;

get_footer();
