<?php
/**
 * Front page — the Vertex Line Solutions homepage.
 *
 * @package Vertex_Line_Solutions
 */

get_header();

$ppe_cat = home_url( '/product-category/ppe-suppliers-jubail-saudi-arabia/' );

// Hero slides. `video`/`poster` are resolved to theme asset URLs.
$hero_slides = array(
	array(
		'classes' => 'hero-slide is-active',
		'theme'   => 'dark',
		'video'   => 'videos/hero.mp4',
		'poster'  => 'images/hero-poster.jpg',
		'eyebrow' => __( 'Simplifying International Procurement', 'vertex-line-solutions' ),
		'title'   => __( 'End-to-End Sourcing Made Simple', 'vertex-line-solutions' ),
		'text'    => __( 'We manage supplier identification, quality checks, pricing, and logistics to deliver a transparent and efficient sourcing experience from factory selection to final delivery.', 'vertex-line-solutions' ),
		'cta'     => __( 'Start Sourcing Today', 'vertex-line-solutions' ),
	),
	array(
		'classes' => 'hero-slide hero-slide--card',
		'theme'   => 'light',
		'video'   => 'videos/hero-texture.mp4',
		'poster'  => 'images/hero-grey-poster.jpg',
		'eyebrow' => '',
		'title'   => __( 'Safety &amp; PPE Solutions You Can Trust', 'vertex-line-solutions' ),
		'text'    => __( 'From industrial safety gear to certified personal protective equipment, we source reliable products that prioritize compliance, durability, and workforce protection across demanding environments.', 'vertex-line-solutions' ),
		'cta'     => __( 'Explore Safety Solutions', 'vertex-line-solutions' ),
	),
	array(
		'classes' => 'hero-slide',
		'theme'   => 'dark',
		'video'   => 'videos/hero-paint.mp4',
		'poster'  => 'images/hero-paint-poster.jpg',
		'eyebrow' => __( 'Engineered for Performance', 'vertex-line-solutions' ),
		'title'   => __( 'Chemicals,<br>Paints &amp; Sealants', 'vertex-line-solutions' ),
		'text'    => __( 'We source high-quality chemicals, industrial paints, and sealants designed for performance, consistency, and long-term reliability across manufacturing, construction, and industrial applications.', 'vertex-line-solutions' ),
		'cta'     => __( 'View Product Range', 'vertex-line-solutions' ),
	),
	array(
		'classes' => 'hero-slide',
		'theme'   => 'dark',
		'video'   => 'videos/hero-oil.mp4',
		'poster'  => 'images/hero-oil-poster.jpg',
		'eyebrow' => __( 'Powering Smooth Performance', 'vertex-line-solutions' ),
		'title'   => __( 'Oil And<br>Lubricants', 'vertex-line-solutions' ),
		'text'    => __( 'Vertex Line Solutions supplies high performance oils and lubricants designed to enhance efficiency, reduce wear, and extend equipment life across industrial and marine applications.', 'vertex-line-solutions' ),
		'cta'     => __( 'View Oil &amp; Lubricant', 'vertex-line-solutions' ),
	),
);
?>

<section class="hero" id="hero">
  <video class="hero-video" id="heroVideo" autoplay muted loop playsinline preload="auto" poster="<?php echo vls_asset( 'images/hero-poster.jpg' ); ?>"></video>
  <div class="hero-overlay" id="heroOverlay"></div>
  <img class="hero-figure" id="heroFigure" src="<?php echo vls_asset( 'images/hero-worker.png' ); ?>" alt="" aria-hidden="true">
  <div class="container"><div class="hero-content" id="heroSlides">
    <?php foreach ( $hero_slides as $slide ) : ?>
    <article class="<?php echo esc_attr( $slide['classes'] ); ?>" data-theme="<?php echo esc_attr( $slide['theme'] ); ?>" data-video="<?php echo vls_asset( $slide['video'] ); ?>" data-poster="<?php echo vls_asset( $slide['poster'] ); ?>">
      <div class="hero-slide__inner">
        <?php if ( $slide['eyebrow'] ) : ?><div class="hero-eyebrow"><?php echo esc_html( $slide['eyebrow'] ); ?></div><?php endif; ?>
        <h1><?php echo wp_kses( $slide['title'], array( 'br' => array() ) ); ?></h1>
        <p><?php echo esc_html( $slide['text'] ); ?></p>
        <a class="btn" href="<?php echo esc_url( $ppe_cat ); ?>"><?php echo esc_html( $slide['cta'] ); ?></a>
      </div>
    </article>
    <?php endforeach; ?>
  </div></div>
  <div class="hero-dots" id="heroDots" aria-label="<?php esc_attr_e( 'Hero slides', 'vertex-line-solutions' ); ?>"></div>
  <div class="hero-nav"><button type="button" id="heroPrev"><?php esc_html_e( 'Prev', 'vertex-line-solutions' ); ?></button><span class="sep">/</span><button type="button" id="heroNext"><?php esc_html_e( 'Next', 'vertex-line-solutions' ); ?></button></div>
</section>

<section class="features"><div class="container">
  <div class="feature"><svg class="feature__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2 4 5v6c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V5l-8-3z"/><polyline points="9 12 11 14 15 10"/></svg><div><h4><?php esc_html_e( 'Certified &amp; Trusted Products', 'vertex-line-solutions' ); ?></h4><p><?php esc_html_e( 'Every product meets strict safety standards.', 'vertex-line-solutions' ); ?></p></div></div>
  <div class="feature"><svg class="feature__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg><div><h4><?php esc_html_e( 'Wide Range of Safety Solutions', 'vertex-line-solutions' ); ?></h4><p><?php esc_html_e( 'Complete safety and industrial solutions in one place.', 'vertex-line-solutions' ); ?></p></div></div>
  <div class="feature"><svg class="feature__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg><div><h4><?php esc_html_e( 'Reliable Business Support', 'vertex-line-solutions' ); ?></h4><p><?php esc_html_e( 'Quick response, smooth delivery, and trusted support.', 'vertex-line-solutions' ); ?></p></div></div>
  <div class="feature"><svg class="feature__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 2 4 5v6c0 5 3.4 8.5 8 10 4.6-1.5 8-5 8-10V5l-8-3z"/><circle cx="12" cy="11" r="2.4"/></svg><div><h4><?php esc_html_e( 'Committed to Workplace Safety', 'vertex-line-solutions' ); ?></h4><p><?php esc_html_e( 'Helping businesses maintain safe and efficient workplaces.', 'vertex-line-solutions' ); ?></p></div></div>
</div></section>

<?php
$categories = array(
	array( 'cat-industrial-tools.png', 'Industrial Tools & Equipments', '/product-category/industrial-tools-and-equipments/' ),
	array( 'cat-construction.png', 'Construction & Infrastructure', '/product-category/construction-and-nfrastructure/' ),
	array( 'cat-electrical.png', 'Electrical & Power Solution', '/product-category/electrical-and-power-solution/' ),
	array( 'cat-automotive.png', 'Automotive & Machinery Spare Parts', '/products/' ),
	array( 'cat-ppe.png', 'Safety & PPE products', '/product-category/ppe-suppliers-jubail-saudi-arabia/' ),
	array( 'cat-oil.png', 'Oil & Lubricants', '/products/' ),
	array( 'cat-general-industrial.png', 'General Industrial Supplies', '/products/' ),
	array( 'cat-hardware.png', 'Hardware & Fasteners', '/products/' ),
	array( 'cat-marine.png', 'Marine Supplies & Equipment', '/products/' ),
	array( 'cat-roads.png', 'Roads & Safety Management', '/product-category/roads-and-safety-management/' ),
	array( 'cat-chemicals.png', 'Chemicals, Paints & Sealants', '/product-category/chemicals-paints-and-sealants/' ),
	array( 'cat-gifting.png', 'Corporate Gifting Solutions', '/products/' ),
	array( 'cat-firefighting.png', 'Fire Fighting & Safety Systems', '/products/' ),
	array( 'cat-office.png', 'Office Supplies & Equipments', '/products/' ),
);
?>
<section class="section" id="categories"><div class="container"><div class="sec-head"><h2><?php esc_html_e( 'Shop by Category', 'vertex-line-solutions' ); ?></h2><p><?php esc_html_e( 'Explore our full range of safety and industrial product categories, sourced from trusted brands for every workplace.', 'vertex-line-solutions' ); ?></p></div><div class="cat-grid">
  <?php foreach ( $categories as $c ) : ?>
  <a class="cat" href="<?php echo esc_url( home_url( $c[2] ) ); ?>"><span class="cat__circle"><img src="<?php echo vls_asset( 'images/' . $c[0] ); ?>" alt=""></span><span><?php echo esc_html( $c[1] ); ?></span></a>
  <?php endforeach; ?>
</div></div></section>

<?php
$products = array(
	array( 'ChatGPT-Image-Feb-5-2026-09_06_08-PM.png', 'Makita Industrial Power Tools & Accessories', '/product/makita-industrial-power-tools-accessories/' ),
	array( 'locite.jpg', 'Loctite Adhesives, Sealants & Threadlockers', '/product/loctite-adhesives-sealants-threadlockers/' ),
	array( 'permatex.jpg', 'Permatex Sealants & Adhesives – Professional Grade Automotive & Industrial Solutions', '/product/permatex-sealants-adhesives-professional-grade-automotive-industrial-solutions/' ),
	array( 'ChatGPT-Image-Feb-5-2026-10_08_27-PM.png', 'Road Works Safety Barriers & Equipment', '/product/plastic-road-barriers-professional-traffic-control-safety-solutions/' ),
	array( 'flood-image.jpg', 'Temporary Flood Protection Barrier', '/product/plastic-flood-barriers-rapid-deployment-water-control-system/' ),
	array( 'bessy-1.jpg', 'Bessey Tools & Equipment – Professional Clamping Solutions', '/product/bessey-tools-equipment-professional-clamping-solutions/' ),
	array( 'honeywell-image-2-Waiz-Enterprise.png', 'Honeywell High Ankle Safety Shoes (Code: TOM) – Model 9525', '/product/honeywell-high-ankle-safety-shoes-code-tom-model-9525/' ),
	array( 'pad-eye-tester-1.png', 'Heavy-Duty Pad Eye Load Test Frame with Hydraulic System', '/product/pad-eye-tester/' ),
	array( 'dewalt-image-2-Waiz-Enterprise.png', 'DeWalt Power Tools & Drills', '/product/dewalt-power-tools-drills/' ),
	array( 'allen-cooper.jpg', 'Allen Cooper AC-1426 Hi-Ankle Safety Shoe with PU-Rubber Sole', '/product/allen-cooper-ac-1426-hi-ankle-safety-shoe-with-pu-rubber-sole/' ),
);
?>
<section class="section products-section" id="products"><div class="container"><div class="sec-head"><h2><?php esc_html_e( 'Featured Products', 'vertex-line-solutions' ); ?></h2><p><?php esc_html_e( 'A selection of certified, professional-grade products trusted across industrial and construction sites.', 'vertex-line-solutions' ); ?></p></div><div class="prod-grid">
  <?php foreach ( $products as $p ) : ?>
  <a class="product" href="<?php echo esc_url( home_url( $p[2] ) ); ?>"><div class="product__media"><img src="<?php echo vls_asset( 'images/products/' . $p[0] ); ?>" alt="<?php echo esc_attr( $p[1] ); ?>" loading="lazy"></div><div class="product__body"><h3><?php echo esc_html( $p[1] ); ?></h3></div></a>
  <?php endforeach; ?>
</div><div style="text-align:center;margin-top:36px"><a class="btn" href="<?php echo esc_url( home_url( '/products/' ) ); ?>"><?php esc_html_e( 'View All Products', 'vertex-line-solutions' ); ?></a></div></div></section>

<section class="section section--tight"><div class="container"><div class="ppe-banner"><img src="<?php echo vls_asset( 'images/ppe-banner.png' ); ?>" alt="<?php esc_attr_e( 'PPE Suppliers in Saudi Arabia', 'vertex-line-solutions' ); ?>"><div class="ppe-banner__content"><h2><?php esc_html_e( 'PPE Suppliers in', 'vertex-line-solutions' ); ?><br><?php esc_html_e( 'Saudi Arabia', 'vertex-line-solutions' ); ?></h2><a class="btn btn--ghost" href="<?php echo esc_url( $ppe_cat ); ?>"><?php esc_html_e( 'PPE Products', 'vertex-line-solutions' ); ?></a></div></div></div></section>

<div class="marquee"><div class="marquee__track" id="marqueeTrack">
  <span><?php esc_html_e( 'Your Trusted Partner for Premium Safety &amp; Industrial Products', 'vertex-line-solutions' ); ?> <i class="star">✦</i> <?php esc_html_e( 'Delivering Reliable, Certified Solutions for a Safer Workplace', 'vertex-line-solutions' ); ?> <i class="star">✦</i></span>
  <span><?php esc_html_e( 'Your Trusted Partner for Premium Safety &amp; Industrial Products', 'vertex-line-solutions' ); ?> <i class="star">✦</i> <?php esc_html_e( 'Delivering Reliable, Certified Solutions for a Safer Workplace', 'vertex-line-solutions' ); ?> <i class="star">✦</i></span>
</div></div>

<section class="section" id="commitment"><div class="container">
  <div class="sec-head"><h2><?php esc_html_e( 'Our Commitment', 'vertex-line-solutions' ); ?></h2><p><?php esc_html_e( 'Our products are designed for everyone, environmentally friendly.', 'vertex-line-solutions' ); ?></p></div>
  <div class="commit-grid">
    <div class="commit"><svg class="commit__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M11 21c-4-1-8-4-8-10 4 0 7 1 8 5 1-4 4-5 8-5 0 6-4 9-8 10z"/><path d="M11 21v-6"/></svg><h3><?php esc_html_e( 'Trusted Safety Solutions', 'vertex-line-solutions' ); ?></h3><p><?php esc_html_e( 'Get access to certified PPE and industrial tools trusted by professionals across multiple sectors.', 'vertex-line-solutions' ); ?></p></div>
    <div class="commit"><svg class="commit__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="12" cy="12" r="9"/><path d="M15 9a3 3 0 0 0-3-2c-1.7 0-3 1-3 2.4 0 3 6 1.6 6 4.6 0 1.5-1.4 2.5-3 2.5a3 3 0 0 1-3-2"/><path d="M12 6v1.5M12 16.5V18"/></svg><h3><?php esc_html_e( 'Competative Pricing', 'vertex-line-solutions' ); ?></h3><p><?php esc_html_e( 'We offer high-quality products at affordable rates, ideal for businesses of all sizes.', 'vertex-line-solutions' ); ?></p></div>
    <div class="commit"><svg class="commit__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M1 3h13v11H1z"/><path d="M14 7h4l3 3v4h-7z"/><circle cx="5.5" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/></svg><h3><?php esc_html_e( 'Fast &amp; Reliable Delivery', 'vertex-line-solutions' ); ?></h3><p><?php esc_html_e( 'Enjoy quick, hassle-free delivery across the UAE with guaranteed product quality.', 'vertex-line-solutions' ); ?></p></div>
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
<section class="section partners"><div class="container"><div class="sec-head" style="max-width:900px"><h2><?php esc_html_e( 'Our Trusted Partners', 'vertex-line-solutions' ); ?></h2><p><?php esc_html_e( 'We collaborate with leading suppliers and service partners to ensure you receive reliable products, consistent quality, and dependable support. Our partnerships help us deliver better value, faster service, and a wider selection of safety and industrial solutions for every workplace.', 'vertex-line-solutions' ); ?></p></div><div class="partner-row">
  <?php foreach ( $partners as $pt ) : ?><img src="<?php echo vls_asset( 'images/' . $pt[0] ); ?>" alt="<?php echo esc_attr( $pt[1] ); ?>"><?php endforeach; ?>
</div></div></section>

<section class="section"><div class="container"><div class="sec-head"><h2><?php esc_html_e( 'Customer Say!', 'vertex-line-solutions' ); ?></h2><p><?php esc_html_e( 'Customers love our products and we always strive to please them all.', 'vertex-line-solutions' ); ?></p></div>
  <div class="testi-grid">
    <div class="testi"><div class="testi__stars">★★★★★</div><div class="testi__head"><span class="testi__name">Susan Gibson.</span><span class="testi__badge">✓ <?php esc_html_e( 'Verified Buyer', 'vertex-line-solutions' ); ?></span></div><p><?php esc_html_e( 'vertexline Solutions has become our go-to place for all safety equipment. Their products are reliable, well-priced, and delivered right on time. Truly a hassle-free experience!.. Thank you! 🤗', 'vertex-line-solutions' ); ?></p></div>
    <div class="testi"><div class="testi__stars">★★★★★</div><div class="testi__head"><span class="testi__name">Algistino Linonel</span><span class="testi__badge">✓ <?php esc_html_e( 'Verified Buyer', 'vertex-line-solutions' ); ?></span></div><p><?php echo esc_html__( 'We&rsquo;ve been purchasing safety gear from vertexline Solutions for months now, and the quality has always been consistent. They understand exactly what businesses need and provide the best options... 🥰', 'vertex-line-solutions' ); ?></p></div>
    <div class="testi"><div class="testi__stars">★★★★★</div><div class="testi__head"><span class="testi__name">Carie-Gosée H.</span><span class="testi__badge">✓ <?php esc_html_e( 'Verified Buyer', 'vertex-line-solutions' ); ?></span></div><p><?php esc_html_e( 'vertexline Solutions never disappoints. Their safety equipment range is excellent, and the team is always responsive. We trust them completely for all our workplace safety needs. 🤗', 'vertex-line-solutions' ); ?></p></div>
  </div></div></section>

<section class="section" id="blogs" style="background:var(--bg-soft)"><div class="container"><div class="sec-head"><h2><?php esc_html_e( 'Blogs and Insights', 'vertex-line-solutions' ); ?></h2></div>
  <div class="blog-grid">
    <?php
    $recent = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 2, 'ignore_sticky_posts' => true ) );
    if ( $recent->have_posts() ) :
      while ( $recent->have_posts() ) : $recent->the_post();
        $thumb = has_post_thumbnail() ? get_the_post_thumbnail_url( get_the_ID(), 'large' ) : vls_asset( 'images/blog-1.png' );
    ?>
    <article class="blog-card"><a href="<?php the_permalink(); ?>" class="blog-card__media"><img src="<?php echo esc_url( $thumb ); ?>" alt=""><span class="blog-card__tag">BLOG</span></a>
      <div class="blog-card__body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
      <p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24, '&hellip;' ) ); ?></p>
      <a class="blog-card__more" href="<?php the_permalink(); ?>"><?php esc_html_e( 'READ MORE', 'vertex-line-solutions' ); ?> &raquo;</a>
      <div class="blog-card__meta"><span><?php the_author(); ?></span><span class="dot"></span><span><?php echo esc_html( get_the_date() ); ?></span></div></div></article>
    <?php
      endwhile;
      wp_reset_postdata();
    else :
    ?>
    <article class="blog-card"><a href="<?php echo esc_url( home_url( '/blog/why-choosing-the-right-safety-equipment-supplier/' ) ); ?>" class="blog-card__media"><img src="<?php echo vls_asset( 'images/blog-1.png' ); ?>" alt=""><span class="blog-card__tag">BLOG</span></a>
      <div class="blog-card__body"><h3><a href="<?php echo esc_url( home_url( '/blog/why-choosing-the-right-safety-equipment-supplier/' ) ); ?>"><?php esc_html_e( 'Why Choosing the Right Safety Equipment Supplier in Saudi Arabia Matters for Your Business', 'vertex-line-solutions' ); ?></a></h3>
      <p><?php esc_html_e( 'When a worker steps onto a job site, whether it is a petrochemical plant in Jubail or a construction corridor&hellip;', 'vertex-line-solutions' ); ?></p>
      <a class="blog-card__more" href="<?php echo esc_url( home_url( '/blog/why-choosing-the-right-safety-equipment-supplier/' ) ); ?>"><?php esc_html_e( 'READ MORE', 'vertex-line-solutions' ); ?> &raquo;</a>
      <div class="blog-card__meta"><span>WaizUser</span><span class="dot"></span><span>March 29, 2026</span></div></div></article>
    <article class="blog-card"><a href="<?php echo esc_url( home_url( '/blog/mandatory-ppe-for-aramco-approved-projects/' ) ); ?>" class="blog-card__media"><img src="<?php echo vls_asset( 'images/blog-2.jpg' ); ?>" alt=""><span class="blog-card__tag">BLOG</span></a>
      <div class="blog-card__body"><h3><a href="<?php echo esc_url( home_url( '/blog/mandatory-ppe-for-aramco-approved-projects/' ) ); ?>"><?php esc_html_e( 'Mandatory PPE for Aramco Approved Projects in Saudi Arabia', 'vertex-line-solutions' ); ?></a></h3>
      <p><?php esc_html_e( 'Aramco-approved projects require certified PPE including hard hats, safety glasses, gloves, safety footwear, high-visibility clothing, respiratory protection, and fall protection.', 'vertex-line-solutions' ); ?></p>
      <a class="blog-card__more" href="<?php echo esc_url( home_url( '/blog/mandatory-ppe-for-aramco-approved-projects/' ) ); ?>"><?php esc_html_e( 'READ MORE', 'vertex-line-solutions' ); ?> &raquo;</a>
      <div class="blog-card__meta"><span>A Raaz</span><span class="dot"></span><span>February 23, 2026</span></div></div></article>
    <?php endif; ?>
  </div></div></section>

<section class="section" id="contact"><div class="container"><div class="contact-grid">
    <div><h2 class="block-title"><?php esc_html_e( 'Locate US', 'vertex-line-solutions' ); ?></h2><div class="map-wrap"><iframe title="<?php esc_attr_e( 'Map', 'vertex-line-solutions' ); ?>" src="https://maps.google.com/maps?q=Jubail%2C%20Saudi%20Arabia&z=11&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div></div>
    <div><h2 class="block-title"><?php esc_html_e( 'Contact Us', 'vertex-line-solutions' ); ?></h2>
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
      <?php } ?>
    </div>
  </div></div></section>

<?php
get_footer();
