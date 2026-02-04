document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('.site-header');
    const toggle = document.querySelector('.nav-toggle');
    const navMenu = document.getElementById('primary-nav');
    const mainNav = document.querySelector('.main-nav');
    const body = document.body;

    if (!header || !toggle || !navMenu) {
        return;
    }

    const closeMenu = () => {
        toggle.setAttribute('aria-expanded', 'false');
        header.classList.remove('nav-open');
        body.classList.remove('nav-open');
        // Close all dropdowns when menu closes
        const openDropdowns = navMenu.querySelectorAll('.menu-open');
        openDropdowns.forEach(item => item.classList.remove('menu-open'));
    };

    toggle.addEventListener('click', (e) => {
        e.stopPropagation();
        const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
        toggle.setAttribute('aria-expanded', (!isExpanded).toString());
        header.classList.toggle('nav-open', !isExpanded);
        body.classList.toggle('nav-open', !isExpanded);
    });

    // Stop all clicks inside sidebar from bubbling to document
    // Use capture phase to intercept clicks before they bubble
    if (mainNav) {
        mainNav.addEventListener('click', (e) => {
            e.stopPropagation();
            e.stopImmediatePropagation();
        }, true);
        
        mainNav.addEventListener('mousedown', (e) => {
            e.stopPropagation();
            e.stopImmediatePropagation();
        }, true);
    }

    // Close menu when clicking on backdrop (outside sidebar)
    // Use a slight delay to ensure sidebar handlers run first
    document.addEventListener('click', (e) => {
        if (!body.classList.contains('nav-open')) {
            return;
        }
        
        // Double-check if click is inside sidebar or toggle
        const isInsideSidebar = mainNav && (
            mainNav.contains(e.target) || 
            e.target === mainNav ||
            e.target.closest('.main-nav') !== null
        );
        
        const isOnToggle = toggle && (
            toggle.contains(e.target) || 
            e.target === toggle ||
            e.target.closest('.nav-toggle') !== null
        );
        
        // Only close if click is definitely outside both sidebar and toggle
        if (!isInsideSidebar && !isOnToggle) {
            closeMenu();
        }
    }, false); // Bubble phase - after sidebar handlers

    window.addEventListener('resize', () => {
        if (window.innerWidth > 768) {
            closeMenu();
        }
    });

    // Handle dropdown toggles in mobile menu
    // Use event delegation to handle dynamically added menu items
    if (navMenu) {
        navMenu.addEventListener('click', (e) => {
            e.stopPropagation();
            e.stopImmediatePropagation();
            const link = e.target.closest('.menu-item-has-children > a');
            if (link && window.innerWidth <= 768) {
                // Only prevent default for dropdown parent links
                e.preventDefault();
                const parentLi = link.parentElement;
                const isCurrentlyOpen = parentLi.classList.contains('menu-open');
                
                // Close all other open categories first (accordion behavior)
                const allOpenDropdowns = navMenu.querySelectorAll('.menu-item-has-children.menu-open');
                allOpenDropdowns.forEach(item => {
                    if (item !== parentLi) {
                        item.classList.remove('menu-open');
                    }
                });
                
                // Toggle the clicked category
                parentLi.classList.toggle('menu-open', !isCurrentlyOpen);
            }
            // Regular links will navigate normally
        }, true); // Capture phase
    }
    
    // Also stop clicks on the sidebar CTA button
    const sidebarCta = document.querySelector('.sidebar-cta');
    if (sidebarCta) {
        sidebarCta.addEventListener('click', (e) => {
            e.stopPropagation();
            e.stopImmediatePropagation();
        }, true);
        
        sidebarCta.addEventListener('mousedown', (e) => {
            e.stopPropagation();
            e.stopImmediatePropagation();
        }, true);
    }

    initCarousel();
    initParallax();
});

function initCarousel() {
    const carousels = document.querySelectorAll('[data-carousel]');
    if (carousels.length === 0) return;

    carousels.forEach((carousel) => {
        const track = carousel.querySelector('[data-carousel-track]');
        if (!track) return;
        
        const slides = Array.from(track.children);
        if (slides.length === 0) return;
        
        const prevButton = carousel.querySelector('[data-carousel-prev]');
        const nextButton = carousel.querySelector('[data-carousel-next]');

        let currentIndex = 0;

        const updateSlidePosition = () => {
            track.style.transform = `translateX(-${currentIndex * 100}%)`;
        };

        const showPrev = () => {
            currentIndex = (currentIndex - 1 + slides.length) % slides.length;
            updateSlidePosition();
        };

        const showNext = () => {
            currentIndex = (currentIndex + 1) % slides.length;
            updateSlidePosition();
        };

        if (prevButton) prevButton.addEventListener('click', showPrev);
        if (nextButton) nextButton.addEventListener('click', showNext);

        // Auto-advance every 6 seconds
        setInterval(showNext, 6000);
    });
}

function initParallax() {
    const parallaxElements = document.querySelectorAll('.parallax-element');
    if (parallaxElements.length === 0) return;

    let ticking = false;

    const updateParallax = () => {
        const scrollY = window.pageYOffset || window.scrollY;
        const windowHeight = window.innerHeight;
        
        parallaxElements.forEach((element) => {
            const rect = element.getBoundingClientRect();
            const elementTop = rect.top + scrollY;
            const elementCenter = elementTop + (rect.height / 2);
            
            // Calculate distance from viewport center
            const distanceFromCenter = (scrollY + windowHeight / 2) - elementCenter;
            
            // Only apply parallax when element is near viewport
            if (rect.bottom >= 0 && rect.top <= windowHeight) {
                // Different speeds for different elements
                const speed = element.classList.contains('parallax-fast') ? 0.2 : 0.2;
                const translateY = distanceFromCenter * speed;
                
                element.style.transform = `translateY(${-translateY}px)`;
            }
        });

        ticking = false;
    };

    const requestTick = () => {
        if (!ticking) {
            window.requestAnimationFrame(updateParallax);
            ticking = true;
        }
    };

    window.addEventListener('scroll', requestTick, { passive: true });
    window.addEventListener('resize', requestTick);
    
    // Initial call
    updateParallax();
}