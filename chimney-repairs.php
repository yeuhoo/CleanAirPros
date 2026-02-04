<?php
/**
 * Chimney Repairs Page
 * 
 * @package hscustomtheme
 */
get_header(); ?>

<?php get_template_part('template-parts/breadcrumbs'); ?>

<section class="service-hero-section">
    <div class="container">
        <div class="service-hero-content">
            <h1 class="service-hero-title">Chimney Repairs</h1>
            <p class="service-hero-subtitle">Professional chimney repair services to restore your chimney's functionality and safety.</p>
        </div>
    </div>
</section>

<section class="service-content-section">
    <div class="container">
        <div class="service-content-wrapper">
            <div class="service-main-content">
                <h2>Professional Chimney Repair Services</h2>
                <p>Our experienced team specializes in diagnosing and repairing all types of chimney issues. Whether you're dealing with structural damage, water leaks, or deteriorating masonry, we have the expertise to restore your chimney to safe, working condition. Along with repairs, we also provide comprehensive <a href="<?php echo esc_url(home_url('/chimney-services/')); ?>" class="text-blue-600 hover:text-blue-800 underline">chimney maintenance services</a> to prevent future problems.</p>
                
                <h3>Our Chimney Repair Services Include:</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-6 mb-8 justify-items-center">
                    <?php
                    $services = [
                        'Chimney Masonry Repair' => [
                            'slug' => 'chimney-service-chimney-masonry-repair',
                            'description' => 'Chimney masonry repair restores damaged bricks, mortar, and stonework that can compromise your chimney\'s structural integrity. Cracks and deterioration allow water penetration, leading to further damage and safety hazards. Professional masonry repair ensures your chimney is structurally sound, prevents water damage, and extends its lifespan while maintaining its aesthetic appeal.'
                        ],
                        'Chimney Tuckpointing' => [
                            'slug' => 'chimney-service-chimney-tuckpointing',
                            'description' => 'Tuckpointing involves removing deteriorated mortar and replacing it with fresh mortar to restore your chimney\'s structural integrity and appearance. This process prevents water infiltration, stops further deterioration, and maintains your chimney\'s structural stability. Professional tuckpointing protects your investment and prevents costly structural repairs down the line.'
                        ],
                        'Chimney Leaking and Waterproofing' => [
                            'slug' => 'chimney-service-chimney-leaking-and-waterproofing',
                            'description' => 'Chimney waterproofing prevents water from entering your chimney system, which can cause extensive damage including rust, mold, and structural deterioration. Water leaks can damage your home\'s interior, weaken the chimney structure, and create fire hazards. Professional waterproofing creates a protective barrier that keeps your chimney dry and prevents costly water damage.'
                        ],
                        'Smoke Chamber Repair' => [
                            'slug' => 'smoke-chamber-repair',
                            'description' => 'The smoke chamber directs smoke from the fireplace into the flue. Damage or deterioration in this area can cause smoke to back up into your home and create fire hazards. Professional smoke chamber repair ensures proper smoke flow, improves fireplace efficiency, and protects your family from dangerous smoke and carbon monoxide exposure.'
                        ],
                        'Chimney Flue Repair' => [
                            'slug' => 'chimney-flue-repair',
                            'description' => 'The flue is the critical passageway that safely vents smoke and gases from your fireplace. Cracks, blockages, or deterioration in the flue can cause smoke backup, fire hazards, and carbon monoxide poisoning. Professional flue repair restores proper ventilation, ensures safe operation, and protects your family from dangerous gases and fire risks.'
                        ],
                        'Chimney Liner Repair' => [
                            'slug' => 'chimney-liner-repair',
                            'description' => 'Chimney liners protect your home from heat transfer and contain combustion byproducts. Damaged or missing liners create fire hazards, allow toxic gases to enter your home, and reduce chimney efficiency. Professional liner repair or replacement ensures safe operation, improves efficiency, and protects your home from fire and carbon monoxide risks.'
                        ],
                        'Chimney Cap Repair' => [
                            'slug' => 'chimney-cap-repair',
                            'description' => 'Chimney caps prevent water, animals, and debris from entering your chimney. A damaged or missing cap allows water damage, blockages, and animal infestations that can cause costly repairs and safety hazards. Professional cap repair or replacement protects your chimney system, prevents water damage, and keeps unwanted visitors out.'
                        ],
                        'Chimney Crown Repair' => [
                            'slug' => 'chimney-crown-repair',
                            'description' => 'The chimney crown is the top surface that protects the chimney from water damage. Cracks or deterioration in the crown allow water to penetrate the chimney structure, causing extensive damage. Professional crown repair or replacement creates a watertight seal that protects your chimney from the elements and prevents costly structural damage.'
                        ],
                        'Chimney Damper Repair' => [
                            'slug' => 'chimney-damper-repair',
                            'description' => 'The damper controls airflow and prevents heat loss when the fireplace is not in use. A malfunctioning damper wastes energy, allows drafts, and can cause smoke to enter your home. Professional damper repair restores proper operation, improves energy efficiency, and ensures your fireplace functions safely and effectively.'
                        ],
                    ];
                    
                    $total_services = count($services);
                    $index = 0;
                    foreach ($services as $service_name => $service_data) :
                        $index++;
                        $center_class = '';
                        $link_url = '';
                        if ($service_name === 'Chimney Masonry Repair') {
                            $link_url = home_url('/chimney-service-chimney-masonry-repair/');
                        }
                        elseif ($service_name === 'Chimney Tuckpointing') {
                            $link_url = home_url('/chimney-service-chimney-tuckpointing/');
                        }
                        elseif ($service_name === 'Chimney Leaking and Waterproofing') {
                            $link_url = home_url('/chimney-service-chimney-leaking-and-waterproofing/');
                        }
                        elseif ($service_name === 'Smoke Chamber Repair') {
                            $link_url = home_url('/smoke-chamber-repair/');
                        }
                        elseif ($service_name === 'Chimney Flue Repair') {
                            $link_url = home_url('/chimney-flue-repair/');
                        }
                        elseif ($service_name === 'Chimney Liner Repair') {
                            $link_url = home_url('/chimney-liner-repair/');
                        }
                        elseif ($service_name === 'Chimney Cap Repair') {
                            $link_url = home_url('/chimney-cap-repair/');
                        }
                        elseif ($service_name === 'Chimney Crown Repair') {
                            $link_url = home_url('/chimney-crown-repair/');
                        }
                        elseif ($service_name === 'Chimney Damper Repair') {
                            $link_url = home_url('/chimney-damper-repair/');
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

                <h3>Signs Your Chimney Needs Repair</h3>
                <p>If you notice any of the following issues, it's time to call our professionals:</p>
                <ul class="service-list">
                    <li>Cracked or missing bricks or mortar</li>
                    <li>Water leaks or moisture in the chimney</li>
                    <li>White staining (efflorescence) on the exterior</li>
                    <li>Damaged or missing chimney cap</li>
                    <li>Smoke backing up into your home</li>
                    <li>Visible gaps or holes in the flue</li>
                </ul>

                <h3>Why Choose Our Chimney Repair Services</h3>
                <p>With years of experience and a commitment to quality craftsmanship, we ensure that every repair is done right the first time. We use only the highest quality materials and follow industry best practices to ensure your chimney is safe, functional, and built to last.</p>

                <p class="service-gallery-subtitle">We're reserving dedicated spots for photos of each repair service. As new project images arrive, they can easily replace these placeholders without changing the layout.</p>

                <h3>Related Services You May Need</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6 mb-8">
                    <a href="<?php echo esc_url(home_url('/chimney-services/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Chimney Services</h4>
                        <p class="text-gray-600 text-sm">Complete chimney cleaning, inspection, and installation services for optimal safety.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/fireplace-repairs/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Fireplace Repairs</h4>
                        <p class="text-gray-600 text-sm">Professional fireplace repair, cleaning, and maintenance services.</p>
                    </a>
                    <a href="<?php echo esc_url(home_url('/dryer-vent-cleaning/')); ?>" class="block bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow duration-300">
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">Dryer Vent Cleaning</h4>
                        <p class="text-gray-600 text-sm">Keep your dryer running efficiently and safely with professional vent cleaning.</p>
                    </a>
                </div>

                <div class="service-cta-box">
                    <h3>Need Chimney Repairs?</h3>
                    <p>Contact us today for a free inspection and estimate. We'll assess your chimney and provide a detailed repair plan.</p>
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

