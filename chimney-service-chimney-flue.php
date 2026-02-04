<?php
/**
 * Chimney Flue service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney flue maintenance and repair for safe ventilation. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-service-chimney-flue/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-flue">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-services/') ); ?>">Chimney Services</a> &raquo; Chimney Flue</nav>

        <h1>Chimney Flue</h1>

        <p>The chimney flue is the passageway that safely vents smoke and gases from your fireplace. A damaged or blocked flue can cause smoke to back up into your home, create fire hazards, and allow dangerous carbon monoxide to enter. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Flue Maintenance Matters</h2>
            <p>The chimney flue is the passageway that safely vents smoke and gases from your fireplace. A damaged or blocked flue can cause smoke to back up into your home, create fire hazards, and allow dangerous carbon monoxide to enter.</p>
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
  "name":"Chimney Flue",
  "description":"Professional chimney flue maintenance and repair for safe ventilation.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>