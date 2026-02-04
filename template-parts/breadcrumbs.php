<?php
/**
 * Breadcrumbs Template Part
 * Generates breadcrumbs with BreadcrumbList schema
 * 
 * @package hscustomtheme
 */

// Get current URL path
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$path = str_replace(trim(parse_url(home_url(), PHP_URL_PATH), '/'), '', $path);
$path = trim($path, '/');

// Define breadcrumb structure for different pages
$breadcrumb_map = array(
    // Main service pages
    'chimney-services' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Services', 'url' => '')
    ),
    'chimney-repairs' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Repairs', 'url' => '')
    ),
    'fireplace-repairs' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Fireplace Repairs', 'url' => '')
    ),
    'airduct-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Air Duct Cleaning', 'url' => '')
    ),
    'dryer-vent-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Dryer Vent Cleaning', 'url' => '')
    ),
    
    // Chimney service sub-pages
    'chimney-service-chimney-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Services', 'url' => home_url('/chimney-services/')),
        array('name' => 'Chimney Cleaning', 'url' => '')
    ),
    'chimney-service-chimney-inspection' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Services', 'url' => home_url('/chimney-services/')),
        array('name' => 'Chimney Inspection', 'url' => '')
    ),
    'chimney-service-chimney-installation' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Services', 'url' => home_url('/chimney-services/')),
        array('name' => 'Chimney Installation', 'url' => '')
    ),
    'chimney-service-chimney-flashing' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Services', 'url' => home_url('/chimney-services/')),
        array('name' => 'Chimney Flashing', 'url' => '')
    ),
    'chimney-service-chimney-flue' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Services', 'url' => home_url('/chimney-services/')),
        array('name' => 'Chimney Flue', 'url' => '')
    ),
    'chimney-service-chimney-cap' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Services', 'url' => home_url('/chimney-services/')),
        array('name' => 'Chimney Cap', 'url' => '')
    ),
    'chimney-service-chimney-chase-cover' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Services', 'url' => home_url('/chimney-services/')),
        array('name' => 'Chimney Chase Cover', 'url' => '')
    ),
    'chimney-service-chimney-masonry-repair' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Repairs', 'url' => home_url('/chimney-repairs/')),
        array('name' => 'Chimney Masonry Repair', 'url' => '')
    ),
    'chimney-service-chimney-tuckpointing' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Repairs', 'url' => home_url('/chimney-repairs/')),
        array('name' => 'Chimney Tuckpointing', 'url' => '')
    ),
    'chimney-service-chimney-leaking-and-waterproofing' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Repairs', 'url' => home_url('/chimney-repairs/')),
        array('name' => 'Chimney Leaking and Waterproofing', 'url' => '')
    ),
    
    // Chimney repair sub-pages
    'smoke-chamber-repair' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Repairs', 'url' => home_url('/chimney-repairs/')),
        array('name' => 'Smoke Chamber Repair', 'url' => '')
    ),
    'chimney-flue-repair' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Repairs', 'url' => home_url('/chimney-repairs/')),
        array('name' => 'Chimney Flue Repair', 'url' => '')
    ),
    'chimney-liner-repair' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Repairs', 'url' => home_url('/chimney-repairs/')),
        array('name' => 'Chimney Liner Repair', 'url' => '')
    ),
    'chimney-cap-repair' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Repairs', 'url' => home_url('/chimney-repairs/')),
        array('name' => 'Chimney Cap Repair', 'url' => '')
    ),
    'chimney-crown-repair' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Repairs', 'url' => home_url('/chimney-repairs/')),
        array('name' => 'Chimney Crown Repair', 'url' => '')
    ),
    'chimney-damper-repair' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Chimney Repairs', 'url' => home_url('/chimney-repairs/')),
        array('name' => 'Chimney Damper Repair', 'url' => '')
    ),
    
    // Air duct cleaning sub-pages
    'residential-air-duct-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Air Duct Cleaning', 'url' => home_url('/airduct-cleaning/')),
        array('name' => 'Residential Air Duct Cleaning', 'url' => '')
    ),
    'commercial-air-duct-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Air Duct Cleaning', 'url' => home_url('/airduct-cleaning/')),
        array('name' => 'Commercial Air Duct Cleaning', 'url' => '')
    ),
    'coil-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Air Duct Cleaning', 'url' => home_url('/airduct-cleaning/')),
        array('name' => 'Coil Cleaning', 'url' => '')
    ),
    'blower-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Air Duct Cleaning', 'url' => home_url('/airduct-cleaning/')),
        array('name' => 'Blower Cleaning', 'url' => '')
    ),
    'disinfecting-air-duct' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Air Duct Cleaning', 'url' => home_url('/airduct-cleaning/')),
        array('name' => 'Disinfecting Air Duct', 'url' => '')
    ),
    'unit-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Air Duct Cleaning', 'url' => home_url('/airduct-cleaning/')),
        array('name' => 'Unit Cleaning', 'url' => '')
    ),
    'uv-lights-installation' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Air Duct Cleaning', 'url' => home_url('/airduct-cleaning/')),
        array('name' => 'UV Lights Installation', 'url' => '')
    ),
    'renovation-air-duct-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Air Duct Cleaning', 'url' => home_url('/airduct-cleaning/')),
        array('name' => 'Renovation Air Duct Cleaning', 'url' => '')
    ),
    'ptac-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Air Duct Cleaning', 'url' => home_url('/airduct-cleaning/')),
        array('name' => 'PTAC Cleaning', 'url' => '')
    ),
    
    // Dryer vent cleaning sub-pages
    'commercial-dryer-vent' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Dryer Vent Cleaning', 'url' => home_url('/dryer-vent-cleaning/')),
        array('name' => 'Commercial Dryer Vent', 'url' => '')
    ),
    'property-managements-annual-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Dryer Vent Cleaning', 'url' => home_url('/dryer-vent-cleaning/')),
        array('name' => 'Property Management Annual Cleaning', 'url' => '')
    ),
    'residential-dryer-vent-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Dryer Vent Cleaning', 'url' => home_url('/dryer-vent-cleaning/')),
        array('name' => 'Residential Dryer Vent Cleaning', 'url' => '')
    ),
    'dryer-vent-clog' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Dryer Vent Cleaning', 'url' => home_url('/dryer-vent-cleaning/')),
        array('name' => 'Dryer Vent Clog', 'url' => '')
    ),
    'dryer-vent-repair' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Dryer Vent Cleaning', 'url' => home_url('/dryer-vent-cleaning/')),
        array('name' => 'Dryer Vent Repair', 'url' => '')
    ),
    'dryer-vent-replacement' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Dryer Vent Cleaning', 'url' => home_url('/dryer-vent-cleaning/')),
        array('name' => 'Dryer Vent Replacement', 'url' => '')
    ),
    
    // Fireplace sub-pages
    'fireplace-installation' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Fireplace Repairs', 'url' => home_url('/fireplace-repairs/')),
        array('name' => 'Fireplace Installation', 'url' => '')
    ),
    'fireplace-repair' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Fireplace Repairs', 'url' => home_url('/fireplace-repairs/')),
        array('name' => 'Fireplace Repair', 'url' => '')
    ),
    'fireplace-remodeling' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Fireplace Repairs', 'url' => home_url('/fireplace-repairs/')),
        array('name' => 'Fireplace Remodeling', 'url' => '')
    ),
    'fireplace-cleaning' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Fireplace Repairs', 'url' => home_url('/fireplace-repairs/')),
        array('name' => 'Fireplace Cleaning', 'url' => '')
    ),
    'fireplace-inspection' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Fireplace Repairs', 'url' => home_url('/fireplace-repairs/')),
        array('name' => 'Fireplace Inspection', 'url' => '')
    ),
    'fireplace-maintenance' => array(
        array('name' => 'Home', 'url' => home_url('/')),
        array('name' => 'Fireplace Repairs', 'url' => home_url('/fireplace-repairs/')),
        array('name' => 'Fireplace Maintenance', 'url' => '')
    ),
);

// Get breadcrumbs for current page
$breadcrumbs = isset($breadcrumb_map[$path]) ? $breadcrumb_map[$path] : array(
    array('name' => 'Home', 'url' => home_url('/'))
);

// Don't show breadcrumbs on homepage
if (empty($path) || $path === 'index.php') {
    return;
}

// Generate BreadcrumbList schema
$schema_items = array();
$position = 1;

foreach ($breadcrumbs as $crumb) {
    $item = array(
        '@type' => 'ListItem',
        'position' => $position,
        'name' => $crumb['name']
    );
    
    if (!empty($crumb['url'])) {
        $item['item'] = $crumb['url'];
    }
    
    $schema_items[] = $item;
    $position++;
}

$breadcrumb_schema = array(
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => $schema_items
);

// Output schema
echo '<script type="application/ld+json">' . "\n";
echo wp_json_encode($breadcrumb_schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
echo "\n" . '</script>' . "\n";
?>

<!-- Breadcrumb Navigation -->
<div class="breadcrumb-wrapper">
    <div class="container">
        <nav class="breadcrumbs" aria-label="Breadcrumb">
    <?php
    $total = count($breadcrumbs);
    $current = 1;
    
    foreach ($breadcrumbs as $crumb) :
        $is_last = ($current === $total);
        
        if (!$is_last && !empty($crumb['url'])) : ?>
            <a href="<?php echo esc_url($crumb['url']); ?>"><?php echo esc_html($crumb['name']); ?></a>
            <span class="breadcrumbs-separator">/</span>
        <?php else : ?>
            <span class="breadcrumbs-current"><?php echo esc_html($crumb['name']); ?></span>
        <?php endif;
        
        $current++;
    endforeach;
    ?>
        </nav>
    </div>
</div>
