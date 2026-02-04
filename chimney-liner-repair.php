 <?php
/**
 * Chimney Liner Repair service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney liner repair to ensure safe operation and efficiency. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-liner-repair/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-liner-repair">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-repairs/') ); ?>">Chimney Repairs</a> &raquo; Chimney Liner Repair</nav>

        <h1>Chimney Liner Repair</h1>

        <p>Chimney liners protect your home from heat transfer and contain combustion byproducts. Damaged or missing liners create fire hazards, allow toxic gases to enter your home, and reduce chimney efficiency. Professional liner repair or replacement ensures safe operation, improves efficiency, and protects your home from fire and carbon monoxide risks. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Liner Repair Matters</h2>
            <p>Chimney liners protect your home from heat transfer and contain combustion byproducts. Damaged or missing liners create fire hazards, allow toxic gases to enter your home, and reduce chimney efficiency. Professional liner repair or replacement ensures safe operation, improves efficiency, and protects your home from fire and carbon monoxide risks.</p>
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
  "name":"Chimney Liner Repair",
  "description":"Professional chimney liner repair to ensure safe operation and efficiency.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>