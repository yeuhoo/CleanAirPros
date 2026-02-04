<?php
/**
 * Service Areas Page
 *
 * @package hscustomtheme
 */
get_header(); ?>

<section class="service-hero-section">
    <div class="container">
        <div class="service-hero-content">
            <h1 class="service-hero-title">Service Areas</h1>
            <p class="service-hero-subtitle">Proudly serving homeowners with chimney, fireplace, air duct, and dryer vent services in your area.</p>
        </div>
    </div>
</section>

<section class="service-content-section">
    <div class="container">
        <div class="service-content-wrapper">
            <div class="service-main-content">
                <h2>Where We Work</h2>
                <p>We provide prompt, professional service across our local region. If you don't see your area listed, contact us and we'll confirm availability.</p>

                <div class="service-areas-grid">
                    <div class="service-area-card">
                        <h3>Metro & Downtown</h3>
                        <ul>
                            <li>City Center</li>
                            <li>Old Town</li>
                            <li>Riverside</li>
                            <li>Warehouse District</li>
                        </ul>
                    </div>

                    <div class="service-area-card">
                        <h3>North Region</h3>
                        <ul>
                            <li>North Hills</li>
                            <li>Lakeview</li>
                            <li>Pine Grove</li>
                            <li>Valley Creek</li>
                        </ul>
                    </div>

                    <div class="service-area-card">
                        <h3>South Region</h3>
                        <ul>
                            <li>Southside</li>
                            <li>Brookfield</li>
                            <li>Maplewood</li>
                            <li>Oak Ridge</li>
                        </ul>
                    </div>

                    <div class="service-area-card">
                        <h3>East Region</h3>
                        <ul>
                            <li>Eastwood</li>
                            <li>Greenfield</li>
                            <li>Riverbend</li>
                            <li>Clearwater</li>
                        </ul>
                    </div>

                    <div class="service-area-card">
                        <h3>West Region</h3>
                        <ul>
                            <li>Westpark</li>
                            <li>Sunset Valley</li>
                            <li>Redwood</li>
                            <li>Stonebridge</li>
                        </ul>
                    </div>

                    <div class="service-area-card">
                        <h3>Surrounding Areas</h3>
                        <ul>
                            <li>Mountain View</li>
                            <li>Silver Springs</li>
                            <li>Fairview</li>
                            <li>Hillcrest</li>
                        </ul>
                    </div>
                </div>

                <div class="service-cta-box">
                    <h3>Don't see your area?</h3>
                    <p>We often travel outside these zones. Contact us to confirm and get a free estimate.</p>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="service-cta-button">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>


