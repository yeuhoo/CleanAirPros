<?php
/**
 * Chimney Cleaning service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney cleaning to remove soot and creosote, improving safety and efficiency. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-service-chimney-cleaning/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-cleaning">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-services/') ); ?>">Chimney Services</a> &raquo; Chimney Cleaning</nav>

        <h1>Chimney Cleaning</h1>

        <p>Professional chimney cleaning to remove soot and creosote, improving safety and efficiency. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Cleaning Matters</h2>
            <p>Regular chimney cleaning reduces fire risk, improves ventilation, and extends the life of your chimney and appliances.</p>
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
  "name":"Chimney Cleaning",
  "description":"Professional chimney cleaning to remove soot and creosote, improving safety and efficiency.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>
