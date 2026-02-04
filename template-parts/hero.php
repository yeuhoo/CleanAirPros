<?php
/**
 * Hero Section Template Part
 * 
 * @package hscustomtheme
 */
?>

<?php
$hero_image_jpg = get_stylesheet_directory_uri() . '/assets/images/hero_image_mock_chimney.jpg';
$hero_image_webp = get_stylesheet_directory_uri() . '/assets/images/hero_image_mock_chimney.webp';
?>

<section class="hero-section">
    <div class="hero-image-wrapper">
        <!-- Use picture element for better format support -->
        <picture class="hero-background-picture">
            <?php if (file_exists(get_stylesheet_directory() . '/assets/images/hero_image_mock_chimney.webp')): ?>
            <source srcset="<?php echo esc_url($hero_image_webp); ?>" type="image/webp">
            <?php endif; ?>
            <img 
                src="<?php echo esc_url($hero_image_jpg); ?>" 
                alt="Clean Air Pros - Professional Chimney and Air Duct Cleaning Services"
                class="hero-background-image"
                loading="eager"
                fetchpriority="high"
            >
        </picture>
        <div class="hero-overlay">
            <div class="container">
                <div class="hero-content">
                    <h1 class="hero-title">
                        Clearing the Way to<br />
                        Cleaner Living
                    </h1>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="hero-cta">
                        Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

