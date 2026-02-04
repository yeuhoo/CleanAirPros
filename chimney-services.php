<?php
/**
 * Chimney Services Page
 * 
 * @package hscustomtheme
 */
get_header(); ?>

<?php get_template_part('template-parts/breadcrumbs'); ?>

<section class="service-hero-section">
    <div class="container">
        <div class="service-hero-content">
            <h1 class="service-hero-title">Chimney Services</h1>
            <p class="service-hero-subtitle">Professional chimney cleaning, inspection, and repair services to keep your home safe and your chimney functioning properly.</p>
        </div>
    </div>
</section>

<section class="service-content-section">
    <div class="container">
        <div class="service-content-wrapper">
            <div class="service-main-content">
                <h2>Comprehensive Chimney Services</h2>
                <p>Our expert team provides a full range of chimney services to ensure your fireplace and chimney system operate safely and efficiently. From routine cleaning to <a href="<?php echo esc_url(home_url('/chimney-repairs/')); ?>" class="text-blue-600 hover:text-blue-800 underline">major chimney repairs</a>, we've got you covered. We also offer <a href="<?php echo esc_url(home_url('/fireplace-repairs/')); ?>" class="text-blue-600 hover:text-blue-800 underline">fireplace repair services</a> to keep your entire heating system in top condition.</p>
                
                <h3>Our Chimney Services Include:</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6 mb-8"
                     style="justify-items: center;">
                    <?php
                    $services = [
                        'Chimney Cleaning' => [
                            'slug' => 'chimney-cleaning',
                            'description' => 'Regular chimney cleaning is essential to remove dangerous creosote buildup that can cause chimney fires. A clean chimney also improves airflow, reduces smoke backup, and prevents carbon monoxide from entering your home. Professional cleaning ensures your fireplace operates safely and efficiently.'
                        ],
                        'Chimney Inspection' => [
                            'slug' => 'chimney-inspection',
                            'description' => 'Annual chimney inspections identify potential problems before they become costly repairs or safety hazards. Our certified inspectors thoroughly examine every component to ensure your chimney system is operating safely. Early detection can save you thousands in repair costs and protect your family from fire and carbon monoxide risks.'
                        ],
                        'Chimney Installation' => [
                            'slug' => 'chimney-installation',
                            'description' => 'Proper chimney installation is crucial for safe and efficient fireplace operation. A correctly installed chimney ensures proper ventilation, prevents smoke from entering your home, and meets all safety codes. Professional installation protects your investment and keeps your family safe from fire hazards and carbon monoxide exposure.'
                        ],
                        'Chimney Flashing' => [
                            'slug' => 'chimney-flashing',
                            'description' => 'Chimney flashing prevents water from seeping into your home through the roof-chimney junction. Damaged or improperly installed flashing can lead to costly water damage, mold growth, and structural issues. Proper flashing installation protects your roof, attic, and interior from water damage and extends the life of your chimney.'
                        ],
                        'Chimney Flue' => [
                            'slug' => 'chimney-flue',
                            'description' => 'The chimney flue is the passageway that safely vents smoke and gases from your fireplace. A damaged or blocked flue can cause smoke to back up into your home, create fire hazards, and allow dangerous carbon monoxide to enter. Regular flue maintenance and repair ensures proper ventilation and protects your family\'s safety.'
                        ],
                        'Chimney Cap' => [
                            'slug' => 'chimney-cap',
                            'description' => 'A chimney cap prevents rain, snow, animals, and debris from entering your chimney. Without a proper cap, water damage, blockages, and animal infestations can occur, leading to costly repairs and safety hazards. A well-installed cap protects your chimney system and extends its lifespan while keeping unwanted visitors out.'
                        ],
                        'Chimney Chase Cover' => [
                            'slug' => 'chimney-chase-cover',
                            'description' => 'Chimney chase covers protect the top of prefabricated chimneys from water damage, rust, and deterioration. A damaged or missing chase cover allows water to enter the chimney system, causing rust, structural damage, and potential fire hazards. Proper installation ensures your chimney remains watertight and structurally sound for years to come.'
                        ],
                    ];
                    
                    $total_services = count($services);
                    $index = 0;
                    foreach ($services as $service_name => $service_data) :
                        $index++;
                        $remainder_lg = $total_services % 3; // for lg:grid-cols-3
                        $remainder_md = $total_services % 2; // for md:grid-cols-2
                        $center_class = '';
                        // Center the last item properly on lg (7 items = 1 leftover, should be centered in middle column)
                        if ($index === $total_services && $remainder_lg === 1) {
                            $center_class .= ' lg:col-start-2';
                        }
                        // On md, don't span - just let it be in column 1 
                        $link_url = '';
                        $link_url = '';
                        if ($service_name === 'Chimney Cleaning') {
                            $link_url = home_url('/chimney-service-chimney-cleaning/');
                        }
                        elseif ($service_name === 'Chimney Inspection') {
                            $link_url = home_url('/chimney-service-chimney-inspection/');
                        }
                        elseif ($service_name === 'Chimney Installation') {
                            $link_url = home_url('/chimney-service-chimney-installation/');
                        }
                        elseif ($service_name === 'Chimney Flashing') {
                            $link_url = home_url('/chimney-service-chimney-flashing/');
                        }
                        elseif ($service_name === 'Chimney Flue') {
                            $link_url = home_url('/chimney-service-chimney-flue/');
                        }
                        elseif ($service_name === 'Chimney Cap') {
                            $link_url = home_url('/chimney-service-chimney-cap/');
                        }
                        elseif ($service_name === 'Chimney Chase Cover') {
                            $link_url = home_url('/chimney-service-chimney-chase-cover/');
                        }
                    ?>
                        <div class="service-card-btn flex flex-col rounded-xl overflow-hidden bg-white border border-gray-200 shadow-lg w-full max-w-sm transition-all duration-300 hover:scale-105 hover:shadow-xl hover:-translate-y-2 cursor-pointer <?php echo esc_attr($center_class); ?>" 
                             data-service-name="<?php echo esc_attr($service_name); ?>"
                             data-service-description="<?php echo esc_attr($service_data['description']); ?>"
                             <?php if ($link_url) echo 'data-link="' . $link_url . '"'; ?>
                             role="button"
                             tabindex="0">
                            <div class="w-full h-48 flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200 transition-all duration-300 hover:from-gray-200 hover:to-gray-300">
                                <span class="text-gray-400 text-sm font-medium transition-colors duration-300">Image Placeholder</span>
                            </div>
                            <div class="p-4">
                                <h3 class="card-title text-sm font-semibold text-slate-900 transition-colors duration-300"><?php echo esc_html($service_name); ?></h3>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <h3>Why Regular Chimney Maintenance Matters</h3>
                <p>Regular chimney maintenance is essential for the safety of your home and family. A well-maintained chimney prevents dangerous creosote buildup, reduces fire hazards, and ensures proper ventilation. Our professional services help extend the life of your chimney while keeping your home safe.</p>

                <h3>Related Services You May Need</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6 mb-8">
                    <a href="<?php echo esc_url(home_url('/chimney-repairs/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Chimney Repairs</h4>
                        <p class="text-gray-600 text-sm">Expert repair services for damaged chimneys, including masonry work and waterproofing.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/fireplace-repairs/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Fireplace Repairs</h4>
                        <p class="text-gray-600 text-sm">Complete fireplace repair and maintenance to ensure safe, efficient operation.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/airduct-cleaning/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Air Duct Cleaning</h4>
                        <p class="text-gray-600 text-sm">Professional ductwork cleaning to improve your home's air quality and HVAC efficiency.</p>
                    </a>
                </div>

                <div class="service-cta-box">
                    <h3>Ready to Schedule Your Chimney Service?</h3>
                    <p>Contact us today for a free estimate and professional chimney service.</p>
                    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="service-cta-button">
                        Schedule Free Estimate
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Service Modal/Floating Card -->
<div id="service-modal" class="fixed inset-0 z-[10001] hidden items-center justify-center p-4" style="background-color: rgba(0, 0, 0, 0.65); backdrop-filter: blur(4px);">
    <div class="service-modal-card relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 opacity-0" style="z-index: 10002; scrollbar-width: none; -ms-overflow-style: none;">
        <style>
            .service-modal-card::-webkit-scrollbar {
                display: none;
            }
        </style>
        <!-- Close Button -->
        <button type="button" id="close-modal" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors duration-200 z-10">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
        
        <!-- Modal Content -->
        <div class="p-6 md:p-8">
            <!-- Image -->
            <div class="w-full h-64 md:h-80 rounded-xl overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 mb-6 flex items-center justify-center">
                <span class="text-gray-400 text-lg font-medium">Image Placeholder</span>
            </div>
            
            <!-- Service Name -->
            <h3 id="modal-service-name" class="text-2xl md:text-3xl font-bold text-slate-900 mb-4"></h3>
            
            <!-- Description -->
            <p id="modal-service-description" class="text-gray-700 text-base md:text-lg leading-relaxed mb-6"></p>
            
            <!-- CTA Button -->
            <div class="text-center">
                <a href="<?php echo esc_url(home_url('/contact')); ?>" class="service-cta-button">
                    Schedule Free Estimate
                </a>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    'use strict';
    
    function initServiceModal() {
        const modal = document.getElementById('service-modal');
        if (!modal) return;
        
        const modalCard = modal.querySelector('.service-modal-card');
        const closeModal = document.getElementById('close-modal');
        const serviceName = document.getElementById('modal-service-name');
        const serviceDescription = document.getElementById('modal-service-description');
        const serviceCards = document.querySelectorAll('.service-card-btn');
        
        if (!modalCard || !closeModal || !serviceName || !serviceDescription || serviceCards.length === 0) {
            console.log('Service modal elements not found');
            return;
        }
        
        // Open modal function
        function openModal(name, description) {
            if (!name || !description) return;
            
            serviceName.textContent = name;
            serviceDescription.textContent = description;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Trigger animation
            setTimeout(() => {
                modalCard.classList.remove('scale-95', 'opacity-0');
                modalCard.classList.add('scale-100', 'opacity-100');
            }, 10);
            
            // Prevent body scroll
            document.body.style.overflow = 'hidden';
        }
        
        // Close modal function
        function closeModalFunc() {
            modalCard.classList.remove('scale-100', 'opacity-100');
            modalCard.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }, 300);
        }
        
        // Add click handlers to service cards
        serviceCards.forEach(card => {
            // Click handler
            card.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                
                const link = this.getAttribute('data-link');
                if (link) {
                    window.location.href = link;
                    return false;
                }
                
                const name = this.getAttribute('data-service-name');
                const description = this.getAttribute('data-service-description');
                
                if (name && description) {
                    openModal(name, description);
                }
                return false;
            }, true); // Use capture phase
            
            // Keyboard handler for accessibility
            card.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const link = this.getAttribute('data-link');
                    if (link) {
                        window.location.href = link;
                        return;
                    }
                    
                    const name = this.getAttribute('data-service-name');
                    const description = this.getAttribute('data-service-description');
                    if (name && description) {
                        openModal(name, description);
                    }
                }
            });
        });
        
        // Close modal handlers
        if (closeModal) {
            closeModal.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeModalFunc();
            });
        }
        
        // Close on backdrop click
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                e.preventDefault();
                e.stopPropagation();
                closeModalFunc();
            }
        });
        
        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModalFunc();
            }
        });
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initServiceModal);
    } else {
        initServiceModal();
    }
})();
</script>

<?php get_footer(); ?>

