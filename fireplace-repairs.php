<?php
/**
 * Fireplace Repairs Page
 * 
 * @package hscustomtheme
 */
get_header(); ?>

<?php get_template_part('template-parts/breadcrumbs'); ?>

<section class="service-hero-section">
    <div class="container">
        <div class="service-hero-content">
            <h1 class="service-hero-title">Fireplace Repairs</h1>
            <p class="service-hero-subtitle">Expert fireplace repair services to keep your fireplace safe and functional.</p>
        </div>
    </div>
</section>

<section class="service-content-section">
    <div class="container">
        <div class="service-content-wrapper">
            <div class="service-main-content">
                <h2>Professional Fireplace Services</h2>
                <p>Our expert team provides comprehensive fireplace services to ensure your fireplace operates safely and efficiently. From installation to maintenance, we've got you covered. We also offer complete <a href="<?php echo esc_url(home_url('/chimney-services/')); ?>" class="text-blue-600 hover:text-blue-800 underline">chimney cleaning and inspection services</a> to keep your entire heating system in optimal condition.</p>
                
                <h3>Our Fireplace Services Include:</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6 mb-8 justify-items-center">
                    <?php
                    $services = [
                        'Fireplace Installation' => [
                            'slug' => 'fireplace-installation',
                            'description' => 'Professional fireplace installation ensures your new fireplace is safely and correctly installed according to all building codes and safety standards. Proper installation prevents fire hazards, ensures efficient operation, and protects your home from smoke and carbon monoxide. Expert installation guarantees your fireplace will provide years of safe, efficient heating and enjoyment.'
                        ],
                        'Fireplace Repair' => [
                            'slug' => 'fireplace-repair',
                            'description' => 'Fireplace repair restores your fireplace to safe, working condition when components malfunction or deteriorate. Damaged fireplaces can create fire hazards, allow smoke to enter your home, and waste energy. Professional repair ensures all components function properly, restores safety, and extends your fireplace\'s lifespan while protecting your home and family.'
                        ],
                        'Fireplace Remodeling' => [
                            'slug' => 'fireplace-remodeling',
                            'description' => 'Fireplace remodeling updates your fireplace\'s appearance and functionality to match your home\'s style and improve efficiency. A remodeled fireplace can increase your home\'s value, improve energy efficiency, and create a beautiful focal point. Professional remodeling ensures all work meets safety codes and creates a fireplace you\'ll enjoy for years to come.'
                        ],
                        'Fireplace Cleaning' => [
                            'slug' => 'fireplace-cleaning',
                            'description' => 'Regular fireplace cleaning removes soot, creosote, and debris that accumulate during use. Built-up creosote is highly flammable and can cause dangerous chimney fires. Professional cleaning ensures safe operation, improves efficiency, and prevents fire hazards while maintaining your fireplace\'s appearance and functionality.'
                        ],
                        'Fireplace Inspection' => [
                            'slug' => 'fireplace-inspection',
                            'description' => 'Fireplace inspections identify potential problems before they become costly repairs or safety hazards. Annual inspections ensure your fireplace and chimney system are operating safely and efficiently. Early detection of issues can save thousands in repair costs and protect your family from fire and carbon monoxide risks.'
                        ],
                        'Fireplace Maintenance' => [
                            'slug' => 'fireplace-maintenance',
                            'description' => 'Regular fireplace maintenance keeps your fireplace operating safely and efficiently year after year. Maintenance includes cleaning, inspection, and minor repairs that prevent major issues. Professional maintenance extends your fireplace\'s lifespan, prevents breakdowns, and ensures safe operation, protecting your investment and your family\'s safety.'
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
                        if ($service_name === 'Fireplace Installation') {
                            $link_url = home_url('/fireplace-installation/');
                        }
                        elseif ($service_name === 'Fireplace Repair') {
                            $link_url = home_url('/fireplace-repair/');
                        }
                        elseif ($service_name === 'Fireplace Remodeling') {
                            $link_url = home_url('/fireplace-remodeling/');
                        }
                        elseif ($service_name === 'Fireplace Cleaning') {
                            $link_url = home_url('/fireplace-cleaning/');
                        }
                        elseif ($service_name === 'Fireplace Inspection') {
                            $link_url = home_url('/fireplace-inspection/');
                        }
                        elseif ($service_name === 'Fireplace Maintenance') {
                            $link_url = home_url('/fireplace-maintenance/');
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

                <h3>Why Choose Our Fireplace Services</h3>
                <p>With years of experience and a commitment to quality craftsmanship, we ensure that every fireplace service is done right the first time. We use only the highest quality materials and follow industry best practices to ensure your fireplace is safe, functional, and built to last.</p>

                <h3>Related Services You May Need</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6 mb-8">
                    <a href="<?php echo esc_url(home_url('/chimney-services/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Chimney Services</h4>
                        <p class="text-gray-600 text-sm">Professional chimney cleaning, inspection, and installation services.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/chimney-repairs/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Chimney Repairs</h4>
                        <p class="text-gray-600 text-sm">Expert chimney repair for masonry, waterproofing, and structural issues.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/airduct-cleaning/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Air Duct Cleaning</h4>
                        <p class="text-gray-600 text-sm">Improve indoor air quality with professional air duct cleaning services.</p>
                    </a>
                </div>

                <div class="service-cta-box">
                    <h3>Ready to Schedule Your Fireplace Service?</h3>
                    <p>Contact us today for a free estimate and professional fireplace service.</p>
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

