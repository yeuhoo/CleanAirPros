<?php
/**
 * Chimney Flashing service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney flashing to prevent water damage and protect your home. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-service-chimney-flashing/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-flashing">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-services/') ); ?>">Chimney Services</a> &raquo; Chimney Flashing</nav>

        <h1>Chimney Flashing</h1>

        <p>Chimney flashing prevents water from seeping into your home through the roof-chimney junction. Damaged or improperly installed flashing can lead to costly water damage, mold growth, and structural issues. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Flashing Matters</h2>
            <p>Chimney flashing prevents water from seeping into your home through the roof-chimney junction. Damaged or improperly installed flashing can lead to costly water damage, mold growth, and structural issues.</p>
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
  "name":"Chimney Flashing",
  "description":"Professional chimney flashing to prevent water damage and protect your home.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>