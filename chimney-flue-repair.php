<?php
/**
 * Chimney Flue Repair service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney flue repair to restore safe ventilation and prevent hazards. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-flue-repair/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-flue-repair">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-repairs/') ); ?>">Chimney Repairs</a> &raquo; Chimney Flue Repair</nav>

        <h1>Chimney Flue Repair</h1>

        <p>The flue is the critical passageway that safely vents smoke and gases from your fireplace. Cracks, blockages, or deterioration in the flue can cause smoke backup, fire hazards, and carbon monoxide poisoning. Professional flue repair restores proper ventilation, ensures safe operation, and protects your family from dangerous gases and fire risks. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Flue Repair Matters</h2>
            <p>The flue is the critical passageway that safely vents smoke and gases from your fireplace. Cracks, blockages, or deterioration in the flue can cause smoke backup, fire hazards, and carbon monoxide poisoning. Professional flue repair restores proper ventilation, ensures safe operation, and protects your family from dangerous gases and fire risks.</p>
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
  "name":"Chimney Flue Repair",
  "description":"Professional chimney flue repair to restore safe ventilation and prevent hazards.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>