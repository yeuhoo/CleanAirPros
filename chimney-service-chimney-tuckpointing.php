<?php
/**
 * Chimney Tuckpointing service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney tuckpointing to restore mortar and prevent water infiltration. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-service-chimney-tuckpointing/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-tuckpointing">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-repairs/') ); ?>">Chimney Repairs</a> &raquo; Chimney Tuckpointing</nav>

        <h1>Chimney Tuckpointing</h1>

        <p>Tuckpointing involves removing deteriorated mortar and replacing it with fresh mortar to restore your chimney's structural integrity and appearance. This process prevents water infiltration, stops further deterioration, and maintains your chimney's structural stability. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Tuckpointing Matters</h2>
            <p>Tuckpointing involves removing deteriorated mortar and replacing it with fresh mortar to restore your chimney's structural integrity and appearance. This process prevents water infiltration, stops further deterioration, and maintains your chimney's structural stability.</p>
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
  "name":"Chimney Tuckpointing",
  "description":"Professional chimney tuckpointing to restore mortar and prevent water infiltration.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>