<?php
/**
 * Chimney Leaking and Waterproofing service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney waterproofing to prevent water damage and protect your home. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-service-chimney-leaking-and-waterproofing/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-leaking-waterproofing">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-repairs/') ); ?>">Chimney Repairs</a> &raquo; Chimney Leaking and Waterproofing</nav>

        <h1>Chimney Leaking and Waterproofing</h1>

        <p>Chimney waterproofing prevents water from entering your chimney system, which can cause extensive damage including rust, mold, and structural deterioration. Water leaks can damage your home's interior, weaken the chimney structure, and create fire hazards. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Waterproofing Matters</h2>
            <p>Chimney waterproofing prevents water from entering your chimney system, which can cause extensive damage including rust, mold, and structural deterioration. Water leaks can damage your home's interior, weaken the chimney structure, and create fire hazards.</p>
        </section>

        <section class="service-cta">
            <a class="cta-button" href="<?php echo esc_url( home_url('/contact') ); ?>">Schedule a Free Estimate</a>
        </section>
    </div>
</main>

<script type="application/ld+json">
{
  "@context":"https://schema.org",
  "@type":"Service",
  "name":"Chimney Leaking and Waterproofing",
  "description":"Professional chimney waterproofing to prevent water damage and protect your home.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>