<?php
/**
 * Contact Page
 * 
 * @package hscustomtheme
 */
get_header(); ?>

<section class="service-hero-section">
    <div class="container">
        <div class="service-hero-content">
            <h1 class="service-hero-title">Contact Us</h1>
            <p class="service-hero-subtitle">Get in touch with us for all your chimney and air duct cleaning needs.</p>
        </div>
    </div>
</section>

<section class="service-content-section">
    <div class="container">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-start">
            <!-- Left Column - Form -->
            <div class="service-main-content">
                <h2>Get In Touch</h2>
                
                <?php
                // Display success message
                if (isset($_GET['contact_sent']) && $_GET['contact_sent'] === 'success') {
                    echo '<div class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg text-green-800">
                        <strong>Thank you!</strong> Your message has been sent successfully. We\'ll get back to you soon.
                    </div>';
                }
                // Display error message
                if (isset($_GET['contact_sent']) && $_GET['contact_sent'] === 'error') {
                    echo '<div class="mt-6 p-4 bg-red-50 border border-red-200 rounded-lg text-red-800">
                        <strong>Oops!</strong> There was an error sending your message. Please try again or call us directly.
                    </div>';
                }
                ?>
                
                <form class="mt-10 p-8 md:p-12 bg-white rounded-xl border border-gray-200 shadow-lg flex flex-col gap-6" method="POST" action="<?php echo esc_url($_SERVER['REQUEST_URI']); ?>" id="contact-form">
                    <?php wp_nonce_field('contact_form_submit', 'contact_form_nonce'); ?>
                    <input type="hidden" name="contact_form_submit" value="1">
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="flex flex-col gap-2">
                            <label for="contact_name" class="text-sm font-semibold text-slate-900 tracking-wide cursor-text">Your Name</label>
                            <input type="text" id="contact_name" name="contact_name" class="w-full rounded-lg border-[1.5px] border-gray-200 bg-white px-4 py-3 text-base text-slate-900 placeholder:text-slate-400 shadow-sm transition-all duration-200 focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10 focus:outline-none focus:-translate-y-0.5 hover:border-gray-300 cursor-text" style="cursor: text !important;" required>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="contact_phone" class="text-sm font-semibold text-slate-900 tracking-wide cursor-text">Your Phone</label>
                            <input type="tel" id="contact_phone" name="contact_phone" class="w-full rounded-lg border-[1.5px] border-gray-200 bg-white px-4 py-3 text-base text-slate-900 placeholder:text-slate-400 shadow-sm transition-all duration-200 focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10 focus:outline-none focus:-translate-y-0.5 hover:border-gray-300 cursor-text" style="cursor: text !important;" required>
                        </div>
                    </div>
                    
                    <div class="flex flex-col gap-2">
                        <label for="contact_email" class="text-sm font-semibold text-slate-900 tracking-wide cursor-text">Email Address</label>
                        <input type="email" id="contact_email" name="contact_email" class="w-full rounded-lg border-[1.5px] border-gray-200 bg-white px-4 py-3 text-base text-slate-900 placeholder:text-slate-400 shadow-sm transition-all duration-200 focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10 focus:outline-none focus:-translate-y-0.5 hover:border-gray-300 cursor-text" style="cursor: text !important;" required>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <div class="flex flex-col gap-2">
                            <label for="contact_city" class="text-sm font-semibold text-slate-900 tracking-wide cursor-text">City</label>
                            <input type="text" id="contact_city" name="contact_city" class="w-full rounded-lg border-[1.5px] border-gray-200 bg-white px-4 py-3 text-base text-slate-900 placeholder:text-slate-400 shadow-sm transition-all duration-200 focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10 focus:outline-none focus:-translate-y-0.5 hover:border-gray-300 cursor-text" style="cursor: text !important;" required>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="contact_state" class="text-sm font-semibold text-slate-900 tracking-wide cursor-text">State</label>
                            <input type="text" id="contact_state" name="contact_state" class="w-full rounded-lg border-[1.5px] border-gray-200 bg-white px-4 py-3 text-base text-slate-900 placeholder:text-slate-400 shadow-sm transition-all duration-200 focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10 focus:outline-none focus:-translate-y-0.5 hover:border-gray-300 cursor-text" style="cursor: text !important;" required>
                        </div>
                    </div>
                    
                    <div class="flex flex-col gap-2">
                        <label for="contact_message" class="text-sm font-semibold text-slate-900 tracking-wide cursor-text">Message</label>
                        <textarea id="contact_message" name="contact_message" rows="4" class="w-full rounded-lg border-[1.5px] border-gray-200 bg-white px-4 py-3 text-base text-slate-900 placeholder:text-slate-400 shadow-sm transition-all duration-200 focus:border-slate-900 focus:ring-4 focus:ring-slate-900/10 focus:outline-none focus:-translate-y-0.5 hover:border-gray-300 resize-y min-h-[120px] font-inherit cursor-text" style="cursor: text !important;" required></textarea>
                    </div>
                    
                    <button type="submit" name="submit_contact" class="mt-3 self-start inline-flex items-center justify-center rounded-full bg-slate-900 px-10 py-4 text-sm font-semibold uppercase tracking-wider text-white shadow-lg transition-all duration-200 hover:bg-slate-800 hover:-translate-y-0.5 hover:shadow-xl active:translate-y-0 active:shadow-md" style="cursor: pointer !important; pointer-events: auto !important; position: relative; z-index: 10;">Send Message</button>
                </form>
            </div>
            
            <!-- Right Column - Image -->
            <div class="hidden lg:block">
                <div class="sticky top-8">
                    <div class="w-full h-full rounded-xl overflow-hidden bg-gray-100 border border-gray-200 shadow-lg">
                        <div class="w-full h-[600px] flex items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                            <span class="text-gray-400 text-lg font-medium">Image Placeholder</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php get_footer(); ?>

