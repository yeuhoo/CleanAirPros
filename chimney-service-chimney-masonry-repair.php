<?php
/**
 * Chimney Masonry Repair service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney masonry repair to restore structural integrity and prevent water damage. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-service-chimney-masonry-repair/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-masonry-repair">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-repairs/') ); ?>">Chimney Repairs</a> &raquo; Chimney Masonry Repair</nav>

        <h1>Chimney Masonry Repair</h1>

        <p>Chimney masonry repair restores damaged bricks, mortar, and stonework that can compromise your chimney's structural integrity. Cracks and deterioration allow water penetration, leading to further damage and safety hazards. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Masonry Repair Matters</h2>
            <p>Chimney masonry repair restores damaged bricks, mortar, and stonework that can compromise your chimney's structural integrity. Cracks and deterioration allow water penetration, leading to further damage and safety hazards.</p>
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
  "name":"Chimney Masonry Repair",
  "description":"Professional chimney masonry repair to restore structural integrity and prevent water damage.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>