<?php
/**
 * Chimney Inspection service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney inspection to identify potential problems and ensure safety. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-service-chimney-inspection/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-inspection">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-services/') ); ?>">Chimney Services</a> &raquo; Chimney Inspection</nav>

        <h1>Chimney Inspection</h1>

        <p>Comprehensive chimney inspection to identify potential problems before they become costly repairs or safety hazards. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Inspection Matters</h2>
            <p>Annual chimney inspections identify potential problems before they become costly repairs or safety hazards. Our certified inspectors thoroughly examine every component to ensure your chimney system is operating safely.</p>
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
  "name":"Chimney Inspection",
  "description":"Comprehensive chimney inspection to identify potential problems and ensure safety.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>