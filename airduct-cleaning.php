<?php
/**
 * Airduct Cleaning Page
 * 
 * @package hscustomtheme
 */
get_header(); ?>

<?php get_template_part('template-parts/breadcrumbs'); ?>

<section class="service-hero-section">
    <div class="container">
        <div class="service-hero-content">
            <h1 class="service-hero-title">Airduct Cleaning</h1>
            <p class="service-hero-subtitle">Professional air duct cleaning services to improve your home's air quality.</p>
        </div>
    </div>
</section>

<section class="service-content-section">
    <div class="container">
        <div class="service-content-wrapper">
            <div class="service-main-content">
                <h2>Professional Air Duct Cleaning Services</h2>
                <p>Our expert team provides comprehensive air duct cleaning services to improve your home's air quality and HVAC system efficiency. From residential to commercial, we've got you covered. We also specialize in <a href="<?php echo esc_url(home_url('/dryer-vent-cleaning/')); ?>" class="text-blue-600 hover:text-blue-800 underline">dryer vent cleaning</a> to keep your entire ventilation system safe and efficient.</p>
                
                <h3>Our Air Duct Cleaning Services Include:</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6 mb-8 justify-items-center">
                    <?php
                    $services = [
                        'Residential Air Duct Cleaning' => [
                            'slug' => 'residential-air-duct-cleaning',
                            'description' => 'Regular residential air duct cleaning removes dust, allergens, and contaminants that accumulate in your home\'s ductwork. Clean air ducts improve indoor air quality, reduce allergy symptoms, and help your HVAC system run more efficiently. This service is essential for maintaining a healthy home environment and can reduce energy costs by up to 30%.'
                        ],
                        'Commercial Air Duct Cleaning' => [
                            'slug' => 'commercial-air-duct-cleaning',
                            'description' => 'Commercial air duct cleaning is crucial for maintaining healthy indoor air quality in offices, retail spaces, and other commercial buildings. Clean ducts reduce the spread of airborne illnesses, improve employee productivity, and ensure compliance with health regulations. Regular cleaning also extends the life of your HVAC equipment and reduces maintenance costs.'
                        ],
                        'Coil Cleaning' => [
                            'slug' => 'coil-cleaning',
                            'description' => 'HVAC coil cleaning removes dirt, debris, and microbial growth that accumulates on evaporator and condenser coils. Dirty coils reduce system efficiency, increase energy consumption, and can cause system breakdowns. Professional coil cleaning restores optimal performance, improves air quality, and prevents costly repairs while extending your system\'s lifespan.'
                        ],
                        'Blower Cleaning' => [
                            'slug' => 'blower-cleaning',
                            'description' => 'Blower cleaning removes accumulated dust, debris, and contaminants from your HVAC system\'s blower motor and fan. A clean blower operates more efficiently, reduces energy consumption, and prevents the spread of allergens throughout your home. Regular cleaning also reduces wear on the motor, preventing premature failure and expensive replacements.'
                        ],
                        'Disinfecting Air Duct' => [
                            'slug' => 'disinfecting-air-duct',
                            'description' => 'Air duct disinfection eliminates harmful bacteria, viruses, mold, and other pathogens from your ductwork. This service is especially important after water damage, mold remediation, or to prevent the spread of illnesses. Professional disinfection creates a healthier indoor environment and protects your family from airborne contaminants.'
                        ],
                        'Unit Cleaning' => [
                            'slug' => 'unit-cleaning',
                            'description' => 'Complete HVAC unit cleaning includes cleaning all components including the air handler, coils, blower, and ductwork. This comprehensive service improves system efficiency, reduces energy costs, and extends equipment life. Regular unit cleaning prevents breakdowns, improves air quality, and ensures your system operates at peak performance.'
                        ],
                        'UV Lights Installation' => [
                            'slug' => 'uv-lights-installation',
                            'description' => 'UV light installation in your HVAC system kills bacteria, viruses, and mold spores as air passes through. UV lights are highly effective at improving indoor air quality and preventing microbial growth in your ductwork. This installation helps reduce odors, prevents mold growth, and creates a healthier living environment for your family.'
                        ],
                        'Renovation Air Duct Cleaning' => [
                            'slug' => 'renovation-air-duct-cleaning',
                            'description' => 'Post-renovation air duct cleaning removes construction dust, debris, and particles that enter your ductwork during remodeling projects. Construction materials can contaminate your entire HVAC system and reduce air quality. Professional cleaning after renovations ensures your home\'s air is clean and safe, protecting your family from construction-related pollutants.'
                        ],
                        'PTAC Cleaning' => [
                            'slug' => 'ptac-cleaning',
                            'description' => 'PTAC (Packaged Terminal Air Conditioner) cleaning removes dust, mold, and debris from individual room units. Clean PTAC units operate more efficiently, reduce energy costs, and improve air quality in each room. Regular cleaning prevents breakdowns, extends unit life, and ensures comfortable temperatures throughout your space.'
                        ],
                    ];
                    
                    $total_services = count($services);
                    $index = 0;
                    foreach ($services as $service_name => $service_data) :
                        $index++;
                        $center_class = '';
                        $link_url = '';
                        if ($service_name === 'Residential Air Duct Cleaning') {
                            $link_url = home_url('/residential-air-duct-cleaning/');
                        }
                        elseif ($service_name === 'Commercial Air Duct Cleaning') {
                            $link_url = home_url('/commercial-air-duct-cleaning/');
                        }
                        elseif ($service_name === 'Coil Cleaning') {
                            $link_url = home_url('/coil-cleaning/');
                        }
                        elseif ($service_name === 'Blower Cleaning') {
                            $link_url = home_url('/blower-cleaning/');
                        }
                        elseif ($service_name === 'Disinfecting Air Duct') {
                            $link_url = home_url('/disinfecting-air-duct/');
                        }
                        elseif ($service_name === 'Unit Cleaning') {
                            $link_url = home_url('/unit-cleaning/');
                        }
                        elseif ($service_name === 'UV Lights Installation') {
                            $link_url = home_url('/uv-lights-installation/');
                        }
                        elseif ($service_name === 'Renovation Air Duct Cleaning') {
                            $link_url = home_url('/renovation-air-duct-cleaning/');
                        }
                        elseif ($service_name === 'PTAC Cleaning') {
                            $link_url = home_url('/ptac-cleaning/');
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

                <h3>Why Choose Our Air Duct Cleaning Services</h3>
                <p>With years of experience and state-of-the-art equipment, we ensure that your air ducts are thoroughly cleaned and sanitized. Our professional services help improve indoor air quality, reduce allergens, and enhance your HVAC system's efficiency.</p>

                <h3>Related Services You May Need</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6 mb-8">
                    <a href="<?php echo esc_url(home_url('/dryer-vent-cleaning/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Dryer Vent Cleaning</h4>
                        <p class="text-gray-600 text-sm">Professional dryer vent cleaning to prevent fires and improve dryer efficiency.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/chimney-services/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Chimney Services</h4>
                        <p class="text-gray-600 text-sm">Complete chimney cleaning, inspection, and maintenance for home safety.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/uv-lights-installation/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">UV Lights Installation</h4>
                        <p class="text-gray-600 text-sm">Install UV lights in your HVAC system to kill bacteria and improve air quality.</p>
                    </a>
                </div>

                <div class="service-cta-box">
                    <h3>Ready to Schedule Your Air Duct Cleaning?</h3>
                    <p>Contact us today for a free estimate and professional air duct cleaning service.</p>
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
            }, true);
            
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

