</main>

<footer class="site-footer">
    <div class="footer-cta-bar">
        <div class="container footer-cta-bar__inner">
            <div class="footer-cta-text">
                <span class="pill">We're available 24/7</span>
                <h4>Breathe Easier with Clean Air!</h4>
                <p>Professional chimney and air duct cleaning services to keep your home safe and your air fresh. Schedule your free estimate today!</p>
            </div>
            <div class="footer-cta-actions">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="cta-button">Schedule Free Estimate</a>
            </div>
        </div>
    </div>

    <div class="container footer-inner">
        <div class="footer-brand">
            <h4>Clean Air Pros</h4>
            <p class="footer-text">Clean Air Pros provides professional chimney cleaning, air duct cleaning, dryer vent services, and fireplace maintenance throughout New York City. Our certified technicians deliver reliable service that protects your home and improves indoor air quality.</p>
            <ul class="footer-social">
                <li><a href="#">Instagram</a></li>
                <li><a href="#">Facebook</a></li>
                <li><a href="#">LinkedIn</a></li>
            </ul>
        </div>

        <div class="footer-columns">
            <div class="footer-column">
                <h5>Company</h5>
                <ul class="footer-menu">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
                    <li><a href="<?php echo esc_url(home_url('/about')); ?>">About</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
                    <li><a href="<?php echo esc_url(home_url('/service-areas')); ?>">Service Areas</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h5>Services</h5>
                <ul class="footer-menu">
                    <li><a href="<?php echo esc_url(home_url('/chimney-services')); ?>">Chimney Services</a></li>
                    <li><a href="<?php echo esc_url(home_url('/chimney-repairs')); ?>">Chimney Repairs</a></li>
                    <li><a href="<?php echo esc_url(home_url('/fireplace-services')); ?>">Fireplace Services</a></li>
                    <li><a href="<?php echo esc_url(home_url('/airduct-cleaning')); ?>">Air Duct Cleaning</a></li>
                    <li><a href="<?php echo esc_url(home_url('/dryer-vent-cleaning')); ?>">Dryer Vent Cleaning</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h5>Resources</h5>
                <ul class="footer-menu">
                    <li><a href="<?php echo esc_url(home_url('/faqs')); ?>">FAQs</a></li>
                    <li><a href="<?php echo esc_url(home_url('/service-areas')); ?>">Areas We Serve</a></li>
                    <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Free Estimate</a></li>
                </ul>
            </div>

            <div class="footer-column">
                <h5>Contact Info</h5>
                <ul class="footer-menu">
                    <li>New York, NY</li>
                    <li><a href="mailto:info@cleanairpros.com">info@cleanairpros.com</a></li>
                    <li>Available 24/7</li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy</a>
                <a href="#">Terms</a>
                <a href="#">Support</a>
            </div>
        </div>
    </div>
</footer>

<?php
// Add Schema.org structured data
$current_url = home_url(add_query_arg(NULL, NULL));
$schema_data = array();

// LocalBusiness Schema (for all pages)
$local_business_schema = array(
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    'name' => 'Clean Air Pros',
    'image' => get_stylesheet_directory_uri() . '/assets/images/clean-air-pros-logo-single.png',
    '@id' => home_url('/'),
    'url' => home_url('/'),
    'telephone' => '+1-123-456-7890',
    'priceRange' => '$$',
    'address' => array(
        '@type' => 'PostalAddress',
        'streetAddress' => 'Your Street Address',
        'addressLocality' => 'New York',
        'addressRegion' => 'NY',
        'postalCode' => '10001',
        'addressCountry' => 'US'
    ),
    'geo' => array(
        '@type' => 'GeoCoordinates',
        'latitude' => 40.7128,
        'longitude' => -74.0060
    ),
    'openingHoursSpecification' => array(
        array(
            '@type' => 'OpeningHoursSpecification',
            'dayOfWeek' => array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'),
            'opens' => '00:00',
            'closes' => '23:59'
        )
    ),
    'sameAs' => array(
        'https://www.facebook.com/yourpage',
        'https://www.instagram.com/yourpage'
    ),
    'areaServed' => array(
        array('@type' => 'City', 'name' => 'New York'),
        array('@type' => 'City', 'name' => 'Brooklyn'),
        array('@type' => 'City', 'name' => 'Manhattan'),
        array('@type' => 'City', 'name' => 'Queens'),
        array('@type' => 'City', 'name' => 'Bronx')
    )
);

$schema_data[] = $local_business_schema;

// Service-specific schema based on current page
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$path = str_replace(trim(parse_url(home_url(), PHP_URL_PATH), '/'), '', $path);
$path = trim($path, '/');

$service_schemas = array(
    'chimney-services' => array(
        'name' => 'Chimney Services',
        'description' => 'Professional chimney cleaning, inspection, installation, and repair services.',
        'serviceType' => 'Chimney Service'
    ),
    'chimney-repairs' => array(
        'name' => 'Chimney Repair Services',
        'description' => 'Expert chimney repair including crown repair, flue repair, liner repair, and masonry work.',
        'serviceType' => 'Chimney Repair'
    ),
    'airduct-cleaning' => array(
        'name' => 'Air Duct Cleaning',
        'description' => 'Professional air duct cleaning services for residential and commercial properties.',
        'serviceType' => 'Air Duct Cleaning'
    ),
    'dryer-vent-cleaning' => array(
        'name' => 'Dryer Vent Cleaning',
        'description' => 'Professional dryer vent cleaning, repair, and replacement services.',
        'serviceType' => 'Dryer Vent Cleaning'
    ),
    'fireplace-repairs' => array(
        'name' => 'Fireplace Repair Services',
        'description' => 'Complete fireplace repair, installation, and maintenance services.',
        'serviceType' => 'Fireplace Repair'
    )
);

if (isset($service_schemas[$path])) {
    $service_data = $service_schemas[$path];
    $service_schema = array(
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'serviceType' => $service_data['serviceType'],
        'name' => $service_data['name'],
        'description' => $service_data['description'],
        'provider' => array(
            '@type' => 'LocalBusiness',
            'name' => 'Clean Air Pros',
            'url' => home_url('/')
        ),
        'areaServed' => array(
            array('@type' => 'City', 'name' => 'New York'),
            array('@type' => 'City', 'name' => 'Brooklyn'),
            array('@type' => 'City', 'name' => 'Manhattan')
        ),
        'url' => $current_url
    );
    $schema_data[] = $service_schema;
}

// Output schema markup
if (!empty($schema_data)) {
    foreach ($schema_data as $schema) {
        echo '<script type="application/ld+json">' . "\n";
        echo wp_json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        echo "\n" . '</script>' . "\n";
    }
}
?>

<?php wp_footer(); ?>
</body>
</html>
