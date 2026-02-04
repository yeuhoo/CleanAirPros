<?php
/**
 * Chimney Cap Repair service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney cap repair to prevent debris and water damage. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-cap-repair/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-cap-repair">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-repairs/') ); ?>">Chimney Repairs</a> &raquo; Chimney Cap Repair</nav>

        <h1>Chimney Cap Repair</h1>

        <p>Chimney caps prevent water, animals, and debris from entering your chimney. A damaged or missing cap allows water damage, blockages, and animal infestations that can cause costly repairs and safety hazards. Professional cap repair or replacement protects your chimney system, prevents water damage, and keeps unwanted visitors out. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Cap Repair Matters</h2>
            <p>Chimney caps prevent water, animals, and debris from entering your chimney. A damaged or missing cap allows water damage, blockages, and animal infestations that can cause costly repairs and safety hazards. Professional cap repair or replacement protects your chimney system, prevents water damage, and keeps unwanted visitors out.</p>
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
  "name":"Chimney Cap Repair",
  "description":"Professional chimney cap repair to prevent debris and water damage.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>