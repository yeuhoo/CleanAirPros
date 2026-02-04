<?php
/**
 * Smoke Chamber Repair service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional smoke chamber repair to ensure proper smoke flow and safety. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/smoke-chamber-repair/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page smoke-chamber-repair">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-repairs/') ); ?>">Chimney Repairs</a> &raquo; Smoke Chamber Repair</nav>

        <h1>Smoke Chamber Repair</h1>

        <p>The smoke chamber directs smoke from the fireplace into the flue. Damage or deterioration in this area can cause smoke to back up into your home and create fire hazards. Professional smoke chamber repair ensures proper smoke flow, improves fireplace efficiency, and protects your family from dangerous smoke and carbon monoxide exposure. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Smoke Chamber Repair Matters</h2>
            <p>The smoke chamber directs smoke from the fireplace into the flue. Damage or deterioration in this area can cause smoke to back up into your home and create fire hazards. Professional smoke chamber repair ensures proper smoke flow, improves fireplace efficiency, and protects your family from dangerous smoke and carbon monoxide exposure.</p>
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
  "name":"Smoke Chamber Repair",
  "description":"Professional smoke chamber repair to ensure proper smoke flow and safety.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>