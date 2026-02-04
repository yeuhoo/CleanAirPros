<?php
/**
 * Chimney Crown Repair service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney crown repair to protect from water damage. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-crown-repair/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-crown-repair">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-repairs/') ); ?>">Chimney Repairs</a> &raquo; Chimney Crown Repair</nav>

        <h1>Chimney Crown Repair</h1>

        <p>The chimney crown is the top surface that protects the chimney from water damage. Cracks or deterioration in the crown allow water to penetrate the chimney structure, causing extensive damage. Professional crown repair or replacement creates a watertight seal that protects your chimney from the elements and prevents costly structural damage. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Crown Repair Matters</h2>
            <p>The chimney crown is the top surface that protects the chimney from water damage. Cracks or deterioration in the crown allow water to penetrate the chimney structure, causing extensive damage. Professional crown repair or replacement creates a watertight seal that protects your chimney from the elements and prevents costly structural damage.</p>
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
  "name":"Chimney Crown Repair",
  "description":"Professional chimney crown repair to protect from water damage.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>