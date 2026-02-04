<?php
/**
 * Simple Carousel Section
 *
 * @package hscustomtheme
 */

$carousel_items = [
    ['image' => 'istockphoto-1410656518-612x612.jpg'],
    ['image' => 'istockphoto-1500013546-612x612.jpg'],
    ['image' => 'istockphoto-171573195-612x612.jpg'],
    ['image' => 'istockphoto-625905206-612x612.jpg'],
];
?>

<section class="carousel-section">
    <div class="container">
        <div class="carousel" data-carousel>
            <button class="carousel-btn prev" type="button" data-carousel-prev aria-label="Previous">
                <span>&larr;</span>
            </button>

            <div class="carousel-window">
                <div class="carousel-track" data-carousel-track>
                    <?php foreach ($carousel_items as $item): ?>
                        <figure class="carousel-slide">
                            <div class="carousel-image" style="background-image: url('<?php echo esc_url( get_template_directory_uri() . '/assets/images/' . $item['image'] ); ?>');"></div>
                        </figure>
                    <?php endforeach; ?>
                </div>
            </div>

            <button class="carousel-btn next" type="button" data-carousel-next aria-label="Next">
                <span>&rarr;</span>
            </button>
        </div>
    </div>
</section>

