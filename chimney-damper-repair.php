<?php
/**
 * Chimney Damper Repair service page
 *
 * @package hscustomtheme
 */

// Inject meta description and canonical for this dedicated service page
add_action('wp_head', function() {
    echo '<meta name="description" content="Professional chimney damper repair for proper airflow and energy efficiency. Schedule a free estimate.' . '">';
    echo '<link rel="canonical" href="' . esc_url( home_url('/chimney-damper-repair/') ) . '" />';
}, 1);

get_header();
?>

<main class="service-page chimney-damper-repair">
    <div class="container">
        <nav class="breadcrumbs"><a href="<?php echo esc_url( home_url('/') ); ?>">Home</a> &raquo; <a href="<?php echo esc_url( home_url('/chimney-repairs/') ); ?>">Chimney Repairs</a> &raquo; Chimney Damper Repair</nav>

        <h1>Chimney Damper Repair</h1>

        <p>The damper controls airflow and prevents heat loss when the fireplace is not in use. A malfunctioning damper wastes energy, allows drafts, and can cause smoke to enter your home. Professional damper repair restores proper operation, improves energy efficiency, and ensures your fireplace functions safely and effectively. This is a starter page — replace with full service details, pricing, FAQ, and trust signals.</p>

        <section class="service-details">
            <h2>Why Chimney Damper Repair Matters</h2>
            <p>The damper controls airflow and prevents heat loss when the fireplace is not in use. A malfunctioning damper wastes energy, allows drafts, and can cause smoke to enter your home. Professional damper repair restores proper operation, improves energy efficiency, and ensures your fireplace functions safely and effectively.</p>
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
  "name":"Chimney Damper Repair",
  "description":"Professional chimney damper repair for proper airflow and energy efficiency.",
  "provider":{
    "@type":"LocalBusiness",
    "name":"<?php echo esc_js( get_bloginfo('name') ); ?>",
    "telephone":"<?php echo esc_js( '123-456-7890' ); ?>",
    "address":{"@type":"PostalAddress","addressLocality":"City","addressRegion":"ST"}
  }
}
</script>

<?php get_footer(); ?>