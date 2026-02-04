<?php
/**
 * Chimney Installation service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney installation for safe and efficient fireplace operation. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-service-chimney-installation/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-installation">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-services/') ); ?>">Chimney Services</a> &raquo; Chimney Installation</nav>

        <h1>Chimney Installation</h1>

        <p>Proper chimney installation is crucial for safe and efficient fireplace operation. A correctly installed chimney ensures proper ventilation, prevents smoke from entering your home, and meets all safety codes. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Professional Chimney Installation Matters</h2>
            <p>Proper chimney installation is crucial for safe and efficient fireplace operation. A correctly installed chimney ensures proper ventilation, prevents smoke from entering your home, and meets all safety codes.</p>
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
  "name":"Chimney Installation",
  "description":"Professional chimney installation for safe and efficient fireplace operation.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>