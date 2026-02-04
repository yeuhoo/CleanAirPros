<?php
/**
 * Chimney Cap service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney cap installation to prevent debris and animals from entering. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-service-chimney-cap/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-cap">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-services/') ); ?>">Chimney Services</a> &raquo; Chimney Cap</nav>

        <h1>Chimney Cap</h1>

        <p>A chimney cap prevents rain, snow, animals, and debris from entering your chimney. Without a proper cap, water damage, blockages, and animal infestations can occur, leading to costly repairs and safety hazards. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why a Chimney Cap Matters</h2>
            <p>A chimney cap prevents rain, snow, animals, and debris from entering your chimney. Without a proper cap, water damage, blockages, and animal infestations can occur, leading to costly repairs and safety hazards.</p>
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
  "name":"Chimney Cap",
  "description":"Professional chimney cap installation to prevent debris and animals from entering.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>