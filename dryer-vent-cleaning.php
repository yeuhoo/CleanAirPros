<?php
/**
 * Dryer Vent Cleaning Page
 * 
 * @package hscustomtheme
 */
get_header(); ?>

<?php get_template_part('template-parts/breadcrumbs'); ?>

<section class="service-hero-section">
    <div class="container">
        <div class="service-hero-content">
            <h1 class="service-hero-title">Dryer Vent Cleaning</h1>
            <p class="service-hero-subtitle">Professional dryer vent cleaning services to ensure safety and efficiency.</p>
        </div>
    </div>
</section>

<section class="service-content-section">
    <div class="container">
        <div class="service-content-wrapper">
            <div class="service-main-content">
                <h2>Professional Dryer Vent Cleaning Services</h2>
                <p>Regular dryer vent cleaning is essential for the safety and efficiency of your home. Clogged dryer vents are a leading cause of house fires and can significantly reduce your dryer's performance. Our professional cleaning services ensure your dryer vent is clear, safe, and operating at peak efficiency. We also provide <a href="<?php echo esc_url(home_url('/airduct-cleaning/')); ?>" class="text-blue-600 hover:text-blue-800 underline">air duct cleaning services</a> to improve your entire home's ventilation system.</p>
                
                <h3>Our Dryer Vent Cleaning Services Include:</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6 mb-8">
                    <?php
                    $services = [
                        'Commercial Dryer Vent' => [
                            'slug' => 'commercial-dryer-vent',
                            'description' => 'Commercial dryer vent cleaning is essential for laundromats, hotels, apartment buildings, and other commercial facilities. Clogged commercial vents create serious fire hazards and reduce efficiency, leading to increased energy costs and equipment breakdowns. Regular professional cleaning ensures safety compliance, prevents fires, and maintains optimal dryer performance in high-use environments.'
                        ],
                        'Property Management\'s Annual Cleaning' => [
                            'slug' => 'property-managements-annual-cleaning',
                            'description' => 'Annual dryer vent cleaning for property management companies protects multiple units and reduces liability risks. Clogged vents in rental properties create fire hazards that can affect entire buildings and lead to costly insurance claims. Professional annual cleaning programs ensure tenant safety, reduce maintenance costs, and protect property investments while meeting insurance requirements.'
                        ],
                        'Residential Dryer Vent Cleaning' => [
                            'slug' => 'residential-dryer-vent-cleaning',
                            'description' => 'Residential dryer vent cleaning removes dangerous lint buildup that accumulates in your home\'s dryer vent system. Clogged vents are a leading cause of house fires and can cause your dryer to overheat, work inefficiently, and break down prematurely. Professional cleaning ensures your family\'s safety, reduces energy costs, and extends your dryer\'s lifespan.'
                        ],
                        'Dryer Vent Clog' => [
                            'slug' => 'dryer-vent-clog',
                            'description' => 'Dryer vent clogs create serious fire hazards and prevent your dryer from functioning properly. Lint buildup restricts airflow, causing the dryer to overheat and potentially catch fire. Professional clog removal restores proper ventilation, eliminates fire risks, and ensures your dryer operates safely and efficiently, protecting your home and family.'
                        ],
                        'Dryer Vent Repair' => [
                            'slug' => 'dryer-vent-repair',
                            'description' => 'Damaged dryer vents can cause fires, reduce efficiency, and allow dangerous gases to enter your home. Cracks, holes, or disconnected sections compromise the entire venting system. Professional repair restores proper ventilation, eliminates fire hazards, and ensures your dryer vents safely to the exterior, protecting your home and family from dangerous conditions.'
                        ],
                        'Dryer Vent Replacement' => [
                            'slug' => 'dryer-vent-replacement',
                            'description' => 'Old, damaged, or improperly installed dryer vents pose serious fire and safety risks. Replacement with modern, code-compliant venting ensures proper airflow, prevents lint buildup, and eliminates fire hazards. Professional replacement protects your home, improves dryer efficiency, and provides peace of mind knowing your venting system is safe and up to code.'
                        ],
                    ];
                    
                    $total_services = count($services);
                    $index = 0;
                    foreach ($services as $service_name => $service_data) :
                        $index++;
                        $remainder_lg = $total_services % 3; // for lg:grid-cols-3
                        $remainder_md = $total_services % 2; // for md:grid-cols-2
                        $center_class = '';
                        // Center a lone last item on md and lg breakpoints
                        if ($index === $total_services) {
                            if ($remainder_md === 1) {
                                $center_class .= ' md:col-start-2';
                            }
                            if ($remainder_lg === 1) {
                                $center_class .= ' lg:col-start-2';
                            }
                        }
                        // Balance two items in the last row on lg (place them in cols 2 and 3)
                        if ($index === ($total_services - 1) && $remainder_lg === 2) {
                            $center_class .= ' lg:col-start-2';
                        }
                        $link_url = '';
                        if ($service_name === 'Commercial Dryer Vent') {
                            $link_url = home_url('/commercial-dryer-vent/');
                        }
                        elseif ($service_name === 'Property Management\'s Annual Cleaning') {
                            $link_url = home_url('/property-managements-annual-cleaning/');
                        }
                        elseif ($service_name === 'Residential Dryer Vent Cleaning') {
                            $link_url = home_url('/residential-dryer-vent-cleaning/');
                        }
                        elseif ($service_name === 'Dryer Vent Clog') {
                            $link_url = home_url('/dryer-vent-clog/');
                        }
                        elseif ($service_name === 'Dryer Vent Repair') {
                            $link_url = home_url('/dryer-vent-repair/');
                        }
                        elseif ($service_name === 'Dryer Vent Replacement') {
                            $link_url = home_url('/dryer-vent-replacement/');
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

                <h3>Why Regular Dryer Vent Cleaning is Critical</h3>
                <p>Clogged dryer vents pose serious risks to your home and family:</p>
                <ul class="service-list">
                    <li><strong>Fire Hazard:</strong> Lint buildup is highly flammable and can cause devastating fires</li>
                    <li><strong>Reduced Efficiency:</strong> Clogged vents make your dryer work harder and use more energy</li>
                    <li><strong>Increased Wear:</strong> Overworking your dryer leads to premature breakdowns</li>
                    <li><strong>Carbon Monoxide Risk:</strong> Blocked vents can cause dangerous gas buildup</li>
                    <li><strong>Mold Growth:</strong> Moisture buildup can lead to mold and mildew issues</li>
                </ul>

                <h3>Signs Your Dryer Vent Needs Cleaning</h3>
                <ul class="service-list">
                    <li>Clothes take longer than usual to dry</li>
                    <li>Dryer feels hot to the touch</li>
                    <li>Burning smell when using the dryer</li>
                    <li>Excessive lint around the dryer area</li>
                    <li>No visible air flow from the exterior vent</li>
                    <li>It's been more than a year since last cleaning</li>
                </ul>

                <h3>How Often Should You Clean Your Dryer Vent?</h3>
                <p>We recommend professional dryer vent cleaning at least once a year, or more frequently if you notice any of the warning signs. Regular maintenance prevents dangerous buildup and keeps your dryer running efficiently.</p>

                <h3>Related Services You May Need</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6 mb-8">
                    <a href="<?php echo esc_url(home_url('/airduct-cleaning/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Air Duct Cleaning</h4>
                        <p class="text-gray-600 text-sm">Professional air duct cleaning for better air quality and HVAC efficiency.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/chimney-services/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Chimney Services</h4>
                        <p class="text-gray-600 text-sm">Keep your chimney clean and safe with professional maintenance services.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/residential-air-duct-cleaning/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Residential Air Duct Cleaning</h4>
                        <p class="text-gray-600 text-sm">Specialized residential cleaning for homes and apartments.</p>
                    </a>
                </div>

                <div class="service-cta-box">
                    <h3>Schedule Your Dryer Vent Cleaning Today</h3>
                    <p>Don't wait until it's too late. Protect your home and family with professional dryer vent cleaning services.</p>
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
            return;
        }
        
        function openModal(name, description) {
            if (!name || !description) return;
            
            serviceName.textContent = name;
            serviceDescription.textContent = description;
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            setTimeout(() => {
                modalCard.classList.remove('scale-95', 'opacity-0');
                modalCard.classList.add('scale-100', 'opacity-100');
            }, 10);
            
            document.body.style.overflow = 'hidden';
        }
        
        function closeModalFunc() {
            modalCard.classList.remove('scale-100', 'opacity-100');
            modalCard.classList.add('scale-95', 'opacity-0');
            
            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                document.body.style.overflow = '';
            }, 300);
        }
        
        serviceCards.forEach(card => {
            card.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                e.stopImmediatePropagation();
                
                const linkUrl = this.getAttribute('data-link');
                if (linkUrl) {
                    // Navigate to dedicated page
                    window.location.href = linkUrl;
                    return;
                }
                
                // Fallback to modal behavior
                const name = this.getAttribute('data-service-name');
                const description = this.getAttribute('data-service-description');
                
                if (name && description) {
                    openModal(name, description);
                }
            }, true);
            
            card.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    e.stopPropagation();
                    
                    const linkUrl = this.getAttribute('data-link');
                    if (linkUrl) {
                        // Navigate to dedicated page
                        window.location.href = linkUrl;
                        return;
                    }
                    
                    // Fallback to modal behavior
                    const name = this.getAttribute('data-service-name');
                    const description = this.getAttribute('data-service-description');
                    if (name && description) {
                        openModal(name, description);
                    }
                }
            });
        });
        
        if (closeModal) {
            closeModal.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                closeModalFunc();
            });
        }
        
        modal.addEventListener('click', function(e) {
            if (e.target === modal) {
                e.preventDefault();
                e.stopPropagation();
                closeModalFunc();
            }
        });
        
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModalFunc();
            }
        });
    }
    
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initServiceModal);
    } else {
        initServiceModal();
    }
})();
</script>

<?php get_footer(); ?>

