<?php
/**
 * Chimney Chase Cover service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney chase cover installation to protect from water damage. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-service-chimney-chase-cover/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-chase-cover">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-services/') ); ?>">Chimney Services</a> &raquo; Chimney Chase Cover</nav>

        <h1>Chimney Chase Cover</h1>

        <p>Chimney chase covers protect the top of prefabricated chimneys from water damage, rust, and deterioration. A damaged or missing chase cover allows water to enter the chimney system, causing rust, structural damage, and potential fire hazards. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Chase Cover Matters</h2>
            <p>Chimney chase covers protect the top of prefabricated chimneys from water damage, rust, and deterioration. A damaged or missing chase cover allows water to enter the chimney system, causing rust, structural damage, and potential fire hazards.</p>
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
  "name":"Chimney Chase Cover",
  "description":"Professional chimney chase cover installation to protect from water damage.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>