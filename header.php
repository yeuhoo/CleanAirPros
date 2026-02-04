<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <?php
    // Preload critical assets for better performance
    $stylesheet_uri = get_stylesheet_uri();
    $theme_uri = get_stylesheet_directory_uri();
    ?>
    <!-- Preload Critical CSS -->
    <link rel="preload" href="<?php echo esc_url($stylesheet_uri); ?>" as="style">
    
    <!-- Preconnect to external domains (if needed in future) -->
    <!-- <link rel="preconnect" href="https://fonts.googleapis.com"> -->
    
    <?php
    // Hero image preload (only on homepage)
    if (is_front_page()) :
        $hero_image_webp = $theme_uri . '/assets/images/hero_image_mock_chimney.webp';
        $hero_image_jpg = $theme_uri . '/assets/images/hero_image_mock_chimney.jpg';
    ?>
    <!-- Preload Hero Image for LCP -->
    <link rel="preload" href="<?php echo esc_url($hero_image_webp); ?>" as="image" type="image/webp">
    <link rel="preload" href="<?php echo esc_url($hero_image_jpg); ?>" as="image" type="image/jpeg">
    <?php endif; ?>
    
    <?php
    // Get current page path for meta descriptions
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $path = str_replace(trim(parse_url(home_url(), PHP_URL_PATH), '/'), '', $path);
    $path = trim($path, '/');
    
    // Meta descriptions for each page
    $meta_descriptions = array(
        '' => 'Clean Air Pros offers professional chimney cleaning, air duct cleaning, dryer vent cleaning, and fireplace services in New York. Expert chimney sweeps and air quality specialists.',
        'chimney-services' => 'Professional chimney services in NYC including cleaning, inspection, installation, and maintenance. Licensed chimney sweeps with 24/7 emergency service. Call for free estimate!',
        'chimney-repairs' => 'Expert chimney repair services in New York. We fix chimney crowns, flues, liners, caps, dampers, and masonry. Fast, reliable repairs by certified professionals.',
        'fireplace-repairs' => 'Complete fireplace repair, installation, and maintenance services in NYC. From inspection to remodeling, we keep your fireplace safe and efficient.',
        'airduct-cleaning' => 'Professional air duct cleaning services for residential and commercial properties in New York. Improve air quality and HVAC efficiency. Free estimates available!',
        'dryer-vent-cleaning' => 'Expert dryer vent cleaning in NYC. Prevent fires, reduce energy costs, and extend dryer life. Same-day service available. Licensed and insured professionals.',
        'contact' => 'Contact Clean Air Pros for chimney cleaning, air duct cleaning, and dryer vent services in New York. Call us 24/7 or schedule your free estimate online.',
        'faqs' => 'Frequently asked questions about chimney cleaning, air duct services, and dryer vent maintenance. Get expert answers from Clean Air Pros professionals.',
        'service-areas' => 'Clean Air Pros serves New York City including Manhattan, Brooklyn, Queens, Bronx, and Staten Island. Professional chimney and air duct cleaning services.',
        // Individual chimney service pages
        'chimney-service-chimney-cleaning' => 'Professional chimney cleaning services in NYC. Remove creosote, soot, and debris. Prevent chimney fires. Certified sweeps, competitive pricing.',
        'chimney-service-chimney-inspection' => 'Thorough chimney inspections in New York. Level 1, 2, and 3 inspections by certified professionals. Identify issues before they become costly repairs.',
        'chimney-service-chimney-installation' => 'Expert chimney installation services in NYC. New construction and replacement chimneys. Licensed contractors with quality workmanship.',
        'chimney-service-chimney-flashing' => 'Chimney flashing repair and installation in New York. Prevent water leaks and damage. Professional waterproofing services.',
        'chimney-service-chimney-flue' => 'Chimney flue repair and replacement services. Fix damaged flues, install new liners, ensure proper ventilation and safety.',
        'chimney-service-chimney-cap' => 'Chimney cap installation and repair in NYC. Protect your chimney from rain, animals, and debris. Various styles and materials available.',
        'chimney-service-chimney-chase-cover' => 'Chimney chase cover installation and repair. Prevent water damage with quality chase covers. Custom fabrication available.',
        'chimney-service-chimney-masonry-repair' => 'Expert chimney masonry repair in New York. Fix cracked bricks, deteriorating mortar, and structural issues. Restore chimney integrity.',
        'chimney-service-chimney-tuckpointing' => 'Professional chimney tuckpointing services in NYC. Restore mortar joints, improve appearance, prevent water infiltration.',
        'chimney-service-chimney-leaking-and-waterproofing' => 'Stop chimney leaks with professional waterproofing services. Diagnose and fix water damage, apply protective sealants.',
        // Chimney repair pages
        'smoke-chamber-repair' => 'Smoke chamber repair and parging services in NYC. Fix cracks, improve draft, ensure safe operation. Certified chimney professionals.',
        'chimney-flue-repair' => 'Chimney flue repair and relining services. Fix damaged clay tiles, install stainless steel liners. Improve safety and efficiency.',
        'chimney-liner-repair' => 'Chimney liner repair and replacement in New York. Stainless steel and clay tile liners. Extend chimney life, improve performance.',
        'chimney-cap-repair' => 'Chimney cap repair and replacement services. Fix damaged caps, install new ones. Keep out rain, animals, and debris.',
        'chimney-crown-repair' => 'Chimney crown repair and rebuilding in NYC. Fix cracks, prevent water damage, protect your chimney structure. Expert masonry work.',
        'chimney-damper-repair' => 'Chimney damper repair and replacement services. Fix stuck or broken dampers, improve energy efficiency. Top-sealing dampers available.',
        // Fireplace pages
        'fireplace-installation' => 'Professional fireplace installation in NYC. Gas, wood, and electric fireplaces. Expert installation with safety compliance.',
        'fireplace-repair' => 'Fireplace repair services in New York. Fix broken components, restore functionality, ensure safety. Fast and reliable service.',
        'fireplace-remodeling' => 'Fireplace remodeling and renovation services. Upgrade your fireplace style, improve efficiency, add value to your home.',
        'fireplace-cleaning' => 'Professional fireplace cleaning services in NYC. Remove ash, soot, and creosote buildup. Keep your fireplace safe and efficient.',
        'fireplace-inspection' => 'Comprehensive fireplace inspections in New York. Identify safety issues, assess condition, recommend repairs. Certified inspectors.',
        'fireplace-maintenance' => 'Regular fireplace maintenance services. Annual inspections, cleaning, and minor repairs. Keep your fireplace in top condition.',
        // Air duct pages
        'residential-air-duct-cleaning' => 'Residential air duct cleaning services in NYC. Improve indoor air quality, reduce allergens, increase HVAC efficiency. Free estimates!',
        'commercial-air-duct-cleaning' => 'Commercial air duct cleaning for businesses in New York. Maintain air quality, comply with regulations, reduce energy costs.',
        'coil-cleaning' => 'HVAC coil cleaning services in NYC. Clean evaporator and condenser coils for better efficiency and air quality.',
        'blower-cleaning' => 'Blower motor cleaning services. Remove dust and debris, improve airflow, extend HVAC system life.',
        'disinfecting-air-duct' => 'Air duct disinfecting and sanitizing services in New York. Eliminate bacteria, mold, and viruses. Breathe cleaner, healthier air.',
        'unit-cleaning' => 'Complete HVAC unit cleaning services. Thorough cleaning of all system components for optimal performance.',
        'uv-lights-installation' => 'UV light installation for HVAC systems. Kill bacteria, mold, and viruses. Improve air quality and system efficiency.',
        'renovation-air-duct-cleaning' => 'Post-renovation air duct cleaning services. Remove construction dust and debris. Essential after any remodeling project.',
        'ptac-cleaning' => 'PTAC unit cleaning services in NYC. Clean packaged terminal air conditioners for hotels, apartments, and offices.',
        // Dryer vent pages
        'residential-dryer-vent-cleaning' => 'Residential dryer vent cleaning in New York. Prevent fires, reduce drying time, save energy. Professional service guaranteed.',
        'commercial-dryer-vent' => 'Commercial dryer vent cleaning for laundromats, hotels, and multi-family buildings. Maintain safety and efficiency.',
        'dryer-vent-clog' => 'Dryer vent clog removal services in NYC. Clear blockages, restore airflow, prevent fire hazards. Same-day service available.',
        'dryer-vent-repair' => 'Dryer vent repair services in New York. Fix damaged vents, replace components, ensure proper ventilation.',
        'dryer-vent-replacement' => 'Dryer vent replacement and installation. Upgrade old vents, install proper routing, improve dryer performance.',
        'property-managements-annual-cleaning' => 'Annual cleaning services for property management companies. Maintain air quality and safety in multi-unit buildings. Scheduled maintenance programs.'
    );
    
    // Output meta description if it exists for this page
    if (isset($meta_descriptions[$path])) {
        echo '<meta name="description" content="' . esc_attr($meta_descriptions[$path]) . '">' . "\n    ";
    }
    
    // Open Graph tags for social media sharing
    $current_url = home_url(add_query_arg(NULL, NULL));
    $site_name = 'Clean Air Pros';
    $default_image = get_stylesheet_directory_uri() . '/assets/images/hero_image_mock_chimney.jpg';
    
    // Page-specific Open Graph titles (can be different from meta titles)
    $og_titles = array(
        '' => 'Clean Air Pros NYC - Chimney & Air Duct Cleaning Services',
        'chimney-services' => 'Professional Chimney Services in New York City',
        'chimney-repairs' => 'Expert Chimney Repair Services NYC',
        'fireplace-repairs' => 'Fireplace Repair & Installation Services NYC',
        'airduct-cleaning' => 'Air Duct Cleaning Services - Residential & Commercial',
        'dryer-vent-cleaning' => 'Dryer Vent Cleaning NYC - Fire Prevention Experts',
        'contact' => 'Contact Clean Air Pros - Free Estimate Available',
        'faqs' => 'Frequently Asked Questions - Chimney & Air Duct Services',
        'service-areas' => 'Service Areas - NYC, Manhattan, Brooklyn & More'
    );
    
    $og_title = isset($og_titles[$path]) ? $og_titles[$path] : $site_name;
    $og_description = isset($meta_descriptions[$path]) ? $meta_descriptions[$path] : 'Professional chimney and air duct cleaning services in New York City.';
    $og_image = $default_image;
    $og_type = ($path === '' || $path === '/') ? 'website' : 'article';
    ?>
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="<?php echo esc_attr($og_type); ?>">
    <meta property="og:url" content="<?php echo esc_url($current_url); ?>">
    <meta property="og:title" content="<?php echo esc_attr($og_title); ?>">
    <meta property="og:description" content="<?php echo esc_attr($og_description); ?>">
    <meta property="og:image" content="<?php echo esc_url($og_image); ?>">
    <meta property="og:site_name" content="<?php echo esc_attr($site_name); ?>">
    <meta property="og:locale" content="en_US">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="<?php echo esc_url($current_url); ?>">
    <meta name="twitter:title" content="<?php echo esc_attr($og_title); ?>">
    <meta name="twitter:description" content="<?php echo esc_attr($og_description); ?>">
    <meta name="twitter:image" content="<?php echo esc_url($og_image); ?>">
    
    <?php
    // Canonical URL - tells search engines the preferred URL for this page
    // Remove query strings and use clean URL
    $canonical_url = strtok($current_url, '?');
    ?>
    <link rel="canonical" href="<?php echo esc_url($canonical_url); ?>" />
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <header class="site-header">
        <div class="container header-inner">
            <div class="logo">
                <a class="logo-link" href="<?php echo home_url(); ?>">
                    <picture>
                        <source 
                            srcset="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/clean_air_pros_logo_single.png' ); ?>" 
                            media="(max-width: 900px)"
                        />
                        <img 
                            class="logo-image"
                            src="<?php echo esc_url( get_stylesheet_directory_uri() . '/assets/images/clean_air_pros_logo.png' ); ?>" 
                            alt="Clean Air Pros Logo"
                        />
                    </picture>
                </a>
            </div>

            <button class="nav-toggle" aria-controls="primary-nav" aria-expanded="false">
                <span class="sr-only">Toggle navigation</span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
            </button>

            <nav class="main-nav" aria-label="Primary navigation">
                <?php 
                    wp_nav_menu([
                        'theme_location' => 'header_menu',
                        'container' => false,
                        'menu_class' => 'nav-menu',
                        'menu_id' => 'primary-nav',
                        'fallback_cb' => 'hscustomtheme_default_nav',
                    ]);
                ?>
                <div class="header-cta sidebar-cta">
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="cta-button">
                        Schedule a Free Estimation
                    </a>
                </div>
            </nav>

            <div class="header-cta">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="cta-button">
                    Schedule a Free Estimation
                </a>
            </div>
        </div>
    </header>

<main class="site-main">