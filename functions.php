<?php

function hscustomtheme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('menus');

    register_nav_menus([
        'header_menu' => __('Header Menu', 'hscustomtheme'),
        'footer_menu' => __('footer Menu', 'hscustomtheme'),
    ]);
}
add_action('after_setup_theme', 'hscustomtheme_setup');

// Customize page titles for SEO
function hscustomtheme_custom_title($title_parts) {
    $path = hscustomtheme_get_request_path();
    
    // Custom titles for each page
    $custom_titles = array(
        '' => 'Clean Air Pros NYC | Clean Air Pros',
        'chimney-services' => 'Chimney Services NYC | Cleaning, Inspection & Repair',
        'chimney-repairs' => 'Chimney Repair NYC | Expert Crown, Flue & Liner Repairs',
        'fireplace-repairs' => 'Fireplace Repair & Installation NYC | Clean Air Pros',
        'airduct-cleaning' => 'Air Duct Cleaning NYC | Residential & Commercial',
        'dryer-vent-cleaning' => 'Dryer Vent Cleaning NYC | Fire Prevention Experts',
        'contact' => 'Contact Us | Clean Air Pros NYC | Free Estimate',
        'faqs' => 'FAQs | Chimney & Air Duct Cleaning | Clean Air Pros',
        'service-areas' => 'Service Areas NYC | Manhattan, Brooklyn, Queens & Bronx',
        // Individual chimney service pages
        'chimney-service-chimney-cleaning' => 'Chimney Cleaning NYC | Professional Chimney Sweeps',
        'chimney-service-chimney-inspection' => 'Chimney Inspection NYC | Level 1, 2 & 3 Inspections',
        'chimney-service-chimney-installation' => 'Chimney Installation NYC | New & Replacement Chimneys',
        'chimney-service-chimney-flashing' => 'Chimney Flashing Repair NYC | Waterproofing Services',
        'chimney-service-chimney-flue' => 'Chimney Flue Repair NYC | Liner Installation & Repair',
        'chimney-service-chimney-cap' => 'Chimney Cap Installation NYC | Rain & Animal Protection',
        'chimney-service-chimney-chase-cover' => 'Chimney Chase Cover NYC | Custom Fabrication',
        'chimney-service-chimney-masonry-repair' => 'Chimney Masonry Repair NYC | Brick & Mortar Restoration',
        'chimney-service-chimney-tuckpointing' => 'Chimney Tuckpointing NYC | Mortar Joint Restoration',
        'chimney-service-chimney-leaking-and-waterproofing' => 'Chimney Waterproofing NYC | Stop Leaks & Water Damage',
        // Chimney repair pages
        'smoke-chamber-repair' => 'Smoke Chamber Repair NYC | Parging & Crack Repair',
        'chimney-flue-repair' => 'Chimney Flue Repair NYC | Clay Tile & Steel Liners',
        'chimney-liner-repair' => 'Chimney Liner Repair NYC | Stainless Steel Installation',
        'chimney-cap-repair' => 'Chimney Cap Repair NYC | Replacement & Installation',
        'chimney-crown-repair' => 'Chimney Crown Repair NYC | Crack Repair & Rebuilding',
        'chimney-damper-repair' => 'Chimney Damper Repair NYC | Top-Sealing Dampers',
        // Fireplace pages
        'fireplace-installation' => 'Fireplace Installation NYC | Gas, Wood & Electric',
        'fireplace-repair' => 'Fireplace Repair NYC | Fast & Reliable Service',
        'fireplace-remodeling' => 'Fireplace Remodeling NYC | Renovation & Upgrades',
        'fireplace-cleaning' => 'Fireplace Cleaning NYC | Ash & Creosote Removal',
        'fireplace-inspection' => 'Fireplace Inspection NYC | Safety & Compliance Checks',
        'fireplace-maintenance' => 'Fireplace Maintenance NYC | Annual Service Plans',
        // Air duct pages
        'residential-air-duct-cleaning' => 'Residential Air Duct Cleaning NYC | Home HVAC Service',
        'commercial-air-duct-cleaning' => 'Commercial Air Duct Cleaning NYC | Business HVAC Service',
        'coil-cleaning' => 'HVAC Coil Cleaning NYC | Evaporator & Condenser Coils',
        'blower-cleaning' => 'Blower Motor Cleaning NYC | Improve HVAC Airflow',
        'disinfecting-air-duct' => 'Air Duct Disinfecting NYC | Sanitizing Services',
        'unit-cleaning' => 'HVAC Unit Cleaning NYC | Complete System Service',
        'uv-lights-installation' => 'UV Light Installation NYC | HVAC Air Purification',
        'renovation-air-duct-cleaning' => 'Post-Renovation Duct Cleaning NYC | Construction Cleanup',
        'ptac-cleaning' => 'PTAC Unit Cleaning NYC | Hotel & Apartment HVAC',
        // Dryer vent pages
        'residential-dryer-vent-cleaning' => 'Residential Dryer Vent Cleaning NYC | Fire Prevention',
        'commercial-dryer-vent' => 'Commercial Dryer Vent Cleaning NYC | Multi-Unit Service',
        'dryer-vent-clog' => 'Dryer Vent Clog Removal NYC | Same-Day Service',
        'dryer-vent-repair' => 'Dryer Vent Repair NYC | Professional Installation',
        'dryer-vent-replacement' => 'Dryer Vent Replacement NYC | Upgrade Old Vents',
        'property-managements-annual-cleaning' => 'Property Management Cleaning NYC | Annual Maintenance'
    );
    
    if (isset($custom_titles[$path])) {
        $title_parts['title'] = $custom_titles[$path];
    }
    
    return $title_parts;
}
add_filter('document_title_parts', 'hscustomtheme_custom_title');

function hscustomtheme_assets() {
    $theme_dir = get_stylesheet_directory();
    $theme_uri = get_stylesheet_directory_uri();
    
    // Main stylesheet
    $main_style_path = $theme_dir . '/style.css';
    wp_enqueue_style(
        'main-style',
        get_stylesheet_uri(),
        [],
        file_exists($main_style_path) ? filemtime($main_style_path) : '1.0.0'
    );

    // Small overrides for service cards/pages (kept separate from Tailwind output)
    $service_overrides_path = $theme_dir . '/assets/css/service-overrides.css';
    if (file_exists($service_overrides_path)) {
        wp_enqueue_style(
            'service-overrides',
            $theme_uri . '/assets/css/service-overrides.css',
            ['main-style'],
            filemtime($service_overrides_path)
        );
    }

    // Main JavaScript - deferred for better performance
    $main_js_path = $theme_dir . '/assets/js/main.js';
    if (file_exists($main_js_path)) {
        wp_enqueue_script(
            'main-js',
            $theme_uri . '/assets/js/main.js',
            ['jquery'],
            filemtime($main_js_path),
            true // Load in footer (deferred)
        );
    }
}
add_action('wp_enqueue_scripts', 'hscustomtheme_assets');

// Helper function to get clean path from request
function hscustomtheme_get_request_path() {
    // Check for page query parameter (for plain permalinks)
    if (isset($_GET['page'])) {
        return trim($_GET['page'], '/');
    }
    
    $request_uri = isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '';
    $parsed = parse_url($request_uri);
    $path = isset($parsed['path']) ? trim($parsed['path'], '/') : '';
    $path = rtrim($path, '/');
    
    // Remove WordPress base path
    $home_path = trim(parse_url(home_url(), PHP_URL_PATH), '/');
    if ($home_path && $home_path !== '/' && strpos($path, $home_path) === 0) {
        $path = substr($path, strlen($home_path));
        $path = trim($path, '/');
    }
    
    // Also check $_SERVER['PATH_INFO'] as fallback
    if (empty($path) && isset($_SERVER['PATH_INFO'])) {
        $path = trim($_SERVER['PATH_INFO'], '/');
    }
    
    return $path;
}




// Get list of custom service pages
function hscustomtheme_get_service_pages() {
    return [
        'chimney-services',
        'chimney-repairs',
        'fireplace-repairs',
        'airduct-cleaning',
        'dryer-vent-cleaning',
        'contact',
        'faqs',
        'service-areas',
        'chimney-service-chimney-cleaning',
        'chimney-service-chimney-inspection',
        'chimney-service-chimney-installation',
        'chimney-service-chimney-flashing',
        'chimney-service-chimney-flue',
        'chimney-service-chimney-cap',
        'chimney-service-chimney-chase-cover',
        'chimney-service-chimney-masonry-repair',
        'chimney-service-chimney-tuckpointing',
        'chimney-service-chimney-leaking-and-waterproofing',
        'smoke-chamber-repair',
        'chimney-flue-repair',
        'chimney-liner-repair',
        'chimney-cap-repair',
        'chimney-crown-repair',
        'chimney-damper-repair',
        'fireplace-installation',
        'fireplace-repair',
        'fireplace-remodeling',
        'fireplace-cleaning',
        'fireplace-inspection',
        'fireplace-maintenance',
        'residential-air-duct-cleaning',
        'commercial-air-duct-cleaning',
        'coil-cleaning',
        'blower-cleaning',
        'disinfecting-air-duct',
        'unit-cleaning',
        'uv-lights-installation',
        'renovation-air-duct-cleaning',
        'ptac-cleaning',
        'commercial-dryer-vent',
        'property-managements-annual-cleaning',
        'residential-dryer-vent-cleaning',
        'dryer-vent-clog',
        'dryer-vent-repair',
        'dryer-vent-replacement',
    ];
}



// Template include for all custom pages - same approach as other pages
function hscustomtheme_template_include($template) {
    if (is_admin()) {
        return $template;
    }
    
    $path = hscustomtheme_get_request_path();
    
    // Normalize path for comparison
    $normalized_path = rtrim($path, '/');
    
    // Check for all custom service pages (including individual chimney service pages)
    $service_pages = hscustomtheme_get_service_pages();
    foreach ($service_pages as $page) {
        $normalized_page = rtrim($page, '/');
        if ($normalized_path === $normalized_page) {
            $custom_template = get_template_directory() . '/' . $page . '.php';
            if (file_exists($custom_template)) {
                return $custom_template;
            }
        }
    }
    
    return $template;
}
add_filter('template_include', 'hscustomtheme_template_include', 99);

// Handle Contact Form Submission
add_action('template_redirect', function () {
    // Only process on contact page
    if (hscustomtheme_get_request_path() !== 'contact') {
        return;
    }
    
    // Check if this is a contact form submission
    if (!isset($_POST['contact_form_submit'])) {
        return;
    }

    // Verify nonce for security
    if (!isset($_POST['contact_form_nonce']) || !wp_verify_nonce($_POST['contact_form_nonce'], 'contact_form_submit')) {
        wp_redirect(add_query_arg('contact_sent', 'error', home_url('/contact')));
        exit;
    }

    // Sanitize all input fields
    $name    = sanitize_text_field($_POST['contact_name'] ?? '');
    $phone   = sanitize_text_field($_POST['contact_phone'] ?? '');
    $email   = sanitize_email($_POST['contact_email'] ?? '');
    $city    = sanitize_text_field($_POST['contact_city'] ?? '');
    $state   = sanitize_text_field($_POST['contact_state'] ?? '');
    $message = sanitize_textarea_field($_POST['contact_message'] ?? '');

    // Validate required fields
    if (empty($name) || empty($phone) || empty($email) || empty($city) || empty($state) || empty($message)) {
        wp_redirect(add_query_arg('contact_sent', 'error', home_url('/contact')));
        exit;
    }

    // Email recipient
    $to = 'info@cleanairprosny.com';

    // Email subject
    $subject = 'New Contact Form Submission from ' . $name;

    // Email body
    $body = "You have received a new contact form submission:\n\n";
    $body .= "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Phone: $phone\n";
    $body .= "City: $city\n";
    $body .= "State: $state\n\n";
    $body .= "Message:\n$message\n\n";
    $body .= "---\n";
    $body .= "Submitted from: " . home_url('/contact') . "\n";
    $body .= "Date: " . current_time('F j, Y g:i a');

    // Email headers
    // Note: Don't set 'From' header when WP Mail SMTP "Force From Email" is enabled
    // Let WP Mail SMTP use the configured settings
    $headers = [
        'Reply-To: ' . $name . ' <' . $email . '>',
        'Content-Type: text/plain; charset=UTF-8',
    ];

    // Send email using wp_mail (this automatically uses WP Mail SMTP)
    $sent = wp_mail($to, $subject, $body, $headers);

    // Redirect with success or error message
    if ($sent) {
        wp_redirect(add_query_arg('contact_sent', 'success', home_url('/contact')));
    } else {
        wp_redirect(add_query_arg('contact_sent', 'error', home_url('/contact')));
    }
    exit;
});


function hscustomtheme_default_nav() {
    ?>
    <ul class="nav-menu nav-menu-default" id="primary-nav">
        <li>
            <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
        </li>
        <li>
            <a href="<?php echo esc_url(home_url('/#about')); ?>">About</a>
        </li>
        <li class="menu-item-has-children">
            <a href="<?php echo esc_url(home_url('/services')); ?>">Services</a>
            <ul class="sub-menu">
                <li><a href="<?php echo esc_url(home_url('/chimney-services')); ?>">Chimney Services</a></li>
                <li><a href="<?php echo esc_url(home_url('/chimney-repairs')); ?>">Chimney Repairs</a></li>
                <li><a href="<?php echo esc_url(home_url('/fireplace-repairs')); ?>">Fireplace Repairs</a></li>
                <li><a href="<?php echo esc_url(home_url('/airduct-cleaning')); ?>">Airduct Cleaning</a></li>
                <li><a href="<?php echo esc_url(home_url('/dryer-vent-cleaning')); ?>">Dryer Vent Cleaning</a></li>
            </ul>
        </li>
        <li>
            <a href="<?php echo esc_url(home_url('/service-areas')); ?>">Service Areas</a>
        </li>
        <li>
            <a href="<?php echo esc_url(home_url('/faqs')); ?>">FAQs</a>
        </li>
        <li>
            <a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a>
        </li>
    </ul>
    <?php
}