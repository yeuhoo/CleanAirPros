<?php
/**
 * About Section Template Part
 * 
 * @package hscustomtheme
 */
?>

<section id="about" class="about-section">
    <div class="container">
        <div class="about-content-wrapper">
            <div class="about-text-content parallax-element parallax-slow">
                <p class="about-label">About</p>
                <h2 class="about-title">Clean Air Pros</h2>
                <div class="about-separator"></div>
                <p class="about-description" style="text-align: justify;">
                    Clean Air Pros is your trusted provider of professional chimney cleaning, air duct cleaning, and dryer vent services in New York. With years of experience serving residential and commercial clients across NYC, we're committed to improving your indoor air quality and keeping your home safe.
                </p>
                <p class="about-description" style="text-align: justify;">
                    Our certified technicians specialize in chimney inspections, repairs, and comprehensive HVAC cleaning services. Whether you need annual maintenance or emergency repairs, we're here to help. Contact us today for a free estimate and breathe easier knowing your home is in expert hands.
                </p>
            </div>
            <div class="about-image-content parallax-element parallax-fast">
                <img 
                    src="<?php echo esc_url(get_stylesheet_directory_uri() . '/assets/images/aboutpagemainimage.jpeg'); ?>" 
                    alt="Clean Air Pros - Professional chimney and air duct cleaning team" 
                    loading="lazy"
                    width="400"
                    height="400"
                    class="about-image"
                    style="width: 400px; height: 400px; object-fit: cover; border-radius: 8px;"
                />
            </div>
        </div>
    </div>
</section>

