<footer id="contact" class="bg-surface border-t border-border mt-auto">
    <div class="max-w-7xl mx-auto px-6 py-16">
        
        <!-- Top Section: Logo & Newsletter -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-8 mb-16 border-b border-border pb-10">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex items-center gap-2">
                <svg width="36" height="36" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M20 0 A20 20 0 1 0 40 20 Q20 20 20 0 Z" fill="#703BF7"/>
                </svg>
                <span class="font-display text-xl font-semibold text-white">Estatein</span>
            </a>
            
            <div class="w-full md:w-auto flex items-center bg-bg border border-border rounded-lg overflow-hidden p-1">
                <input type="email" placeholder="Enter Your Email" class="bg-transparent text-white px-4 py-2 w-full md:w-64 focus:outline-none text-sm placeholder:text-muted">
                <button aria-label="Subscribe" class="text-white hover:text-primary p-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </button>
            </div>
        </div>

        <!-- Links Section -->
        <div class="grid grid-cols-2 md:grid-cols-5 gap-8 mb-16">
            <div>
                <h4 class="text-white font-medium mb-6">Home</h4>
                <ul class="space-y-4 text-muted text-sm">
                    <li><a href="#" class="hover:text-white transition">Hero Section</a></li>
                    <li><a href="#" class="hover:text-white transition">Features</a></li>
                    <li><a href="#" class="hover:text-white transition">Properties</a></li>
                    <li><a href="#" class="hover:text-white transition">Testimonials</a></li>
                    <li><a href="#" class="hover:text-white transition">FAQ's</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-medium mb-6">About Us</h4>
                <ul class="space-y-4 text-muted text-sm">
                    <li><a href="<?php echo esc_url( site_url('/about-us/') ); ?>" class="hover:text-white transition">Our Story</a></li>
                    <li><a href="<?php echo esc_url( site_url('/about-us/') ); ?>" class="hover:text-white transition">Our Works</a></li>
                    <li><a href="<?php echo esc_url( site_url('/about-us/') ); ?>" class="hover:text-white transition">How It Works</a></li>
                    <li><a href="<?php echo esc_url( site_url('/about-us/') ); ?>" class="hover:text-white transition">Our Team</a></li>
                    <li><a href="<?php echo esc_url( site_url('/about-us/') ); ?>" class="hover:text-white transition">Our Clients</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-medium mb-6">Properties</h4>
                <ul class="space-y-4 text-muted text-sm">
                    <li><a href="#" class="hover:text-white transition">Portfolio</a></li>
                    <li><a href="#" class="hover:text-white transition">Categories</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-medium mb-6">Services</h4>
                <ul class="space-y-4 text-muted text-sm">
                    <li><a href="#" class="hover:text-white transition">Valuation Mastery</a></li>
                    <li><a href="#" class="hover:text-white transition">Strategic Marketing</a></li>
                    <li><a href="#" class="hover:text-white transition">Negotiation Wizardry</a></li>
                    <li><a href="#" class="hover:text-white transition">Closing Success</a></li>
                    <li><a href="#" class="hover:text-white transition">Property Management</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-medium mb-6">Contact Us</h4>
                <ul class="space-y-4 text-muted text-sm">
                    <li><a href="#" class="hover:text-white transition">Contact Form</a></li>
                    <li><a href="#" class="hover:text-white transition">Our Offices</a></li>
                </ul>
            </div>
        </div>
        
    </div>

    <!-- Bottom Bar -->
    <div class="bg-bg py-6 border-t border-border">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex flex-col md:flex-row items-center gap-2 md:gap-6 text-muted text-sm">
                <span>© <?php echo date( 'Y' ); ?> Estatein. All Rights Reserved.</span>
                <a href="#" class="hover:text-white transition">Terms & Conditions</a>
            </div>
            <div class="flex items-center gap-4 text-muted">
                <a href="<?php echo esc_url( function_exists('get_field') && get_field( 'facebook', 'option' ) ? get_field( 'facebook', 'option' ) : '#' ); ?>" class="hover:text-white transition p-2 bg-surface rounded-full"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg></a>
                <a href="<?php echo esc_url( function_exists('get_field') && get_field( 'linkedin', 'option' ) ? get_field( 'linkedin', 'option' ) : '#' ); ?>" class="hover:text-white transition p-2 bg-surface rounded-full"><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M4.98 3.5c0 1.381-1.11 2.5-2.48 2.5s-2.48-1.119-2.48-2.5c0-1.38 1.11-2.5 2.48-2.5s2.48 1.12 2.48 2.5zm.02 4.5h-5v16h5v-16zm7.982 0h-4.968v16h4.969v-8.399c0-4.67 6.029-5.052 6.029 0v8.399h4.988v-10.131c0-7.88-8.922-7.593-11.018-3.714v-2.155z"/></svg></a>
                <a href="<?php echo esc_url( function_exists('get_field') && get_field( 'instagram', 'option' ) ? get_field( 'instagram', 'option' ) : '#' ); ?>" class="hover:text-white transition p-2 bg-surface rounded-full"><svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg></a>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
