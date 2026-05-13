<?php
get_header(); 
?>

<!-- HERO & SEARCH -->
<section class="max-w-7xl mx-auto px-6 pt-16 pb-12 md:pt-24 md:pb-16 relative z-10">
    <div class="max-w-3xl mb-8">
        <h1 class="font-display text-4xl md:text-5xl font-semibold mb-6 text-white leading-tight">Find Your Dream Property</h1>
        <p class="text-muted leading-relaxed">Welcome to Estatein, where your dream property awaits in every corner of our beautiful world. Explore our curated selection of properties, each offering a unique story and a chance to redefine your life. With categories to suit every dreamer, your journey</p>
    </div>
</section>

<!-- Search Bar Wrapper -->
<div class="max-w-7xl mx-auto px-6 -mt-8 relative z-20 mb-16">
    <div class="bg-surface/60 backdrop-blur-xl p-4 md:p-6 rounded-[1.5rem] md:rounded-[2rem] border border-border shadow-2xl">
        <form method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col gap-4">
            
            <!-- Search Input Row -->
            <div class="flex flex-col md:flex-row items-center gap-4 bg-bg border border-border rounded-xl md:rounded-2xl p-2 relative shadow-inner">
                <input type="text" name="s" id="property-search-input" autocomplete="off" placeholder="Search For A Property" class="flex-grow w-full bg-transparent px-6 py-4 text-white placeholder:text-muted focus:outline-none text-lg" value="<?php echo get_search_query(); ?>">
                
                <!-- Live Search Results Dropdown -->
                <div id="property-search-results" class="absolute top-[110%] left-0 w-full mt-2 bg-surface border border-border rounded-xl shadow-2xl z-50 hidden max-h-[300px] overflow-y-auto divide-y divide-border"></div>

                <button type="submit" class="w-full md:w-auto bg-primary text-white px-10 py-4 rounded-xl font-medium hover:bg-primary-light transition flex items-center justify-center gap-2 whitespace-nowrap text-lg">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                    Find Property
                </button>
            </div>
            
            <!-- Filters Row -->
            <div class="bg-bg border border-border rounded-xl md:rounded-2xl p-4 shadow-inner">
                <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                    <!-- Location -->
                    <div class="bg-surface border border-border rounded-lg px-4 py-3.5 flex items-center justify-between cursor-pointer group hover:border-primary transition">
                        <div class="flex items-center gap-2">
                            <svg class="text-muted group-hover:text-primary transition" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
                            <span class="text-muted text-sm whitespace-nowrap">Location</span>
                        </div>
                        <svg class="text-muted" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </div>
                    <!-- Property Type -->
                    <div class="bg-surface border border-border rounded-lg px-4 py-3.5 flex items-center justify-between cursor-pointer group hover:border-primary transition">
                        <div class="flex items-center gap-2">
                            <svg class="text-muted group-hover:text-primary transition" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path></svg>
                            <span class="text-muted text-sm whitespace-nowrap">Property Type</span>
                        </div>
                        <svg class="text-muted" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </div>
                    <!-- Pricing Range -->
                    <div class="bg-surface border border-border rounded-lg px-4 py-3.5 flex items-center justify-between cursor-pointer group hover:border-primary transition">
                        <div class="flex items-center gap-2">
                            <svg class="text-muted group-hover:text-primary transition" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
                            <span class="text-muted text-sm whitespace-nowrap">Pricing Range</span>
                        </div>
                        <svg class="text-muted" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </div>
                    <!-- Property Size -->
                    <div class="bg-surface border border-border rounded-lg px-4 py-3.5 flex items-center justify-between cursor-pointer group hover:border-primary transition">
                        <div class="flex items-center gap-2">
                            <svg class="text-muted group-hover:text-primary transition" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16v16H4z"></path><path d="M4 12h16"></path><path d="M12 4v16"></path></svg>
                            <span class="text-muted text-sm whitespace-nowrap">Property Size</span>
                        </div>
                        <svg class="text-muted" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </div>
                    <!-- Build Year -->
                    <div class="bg-surface border border-border rounded-lg px-4 py-3.5 flex items-center justify-between cursor-pointer group hover:border-primary transition">
                        <div class="flex items-center gap-2">
                            <svg class="text-muted group-hover:text-primary transition" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect><line x1="16" y1="2" x2="16" y2="6"></line><line x1="8" y1="2" x2="8" y2="6"></line><line x1="3" y1="10" x2="21" y2="10"></line></svg>
                            <span class="text-muted text-sm whitespace-nowrap">Build Year</span>
                        </div>
                        <svg class="text-muted" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </div>
                </div>
            </div>
            <!-- Hidden field to filter specifically for custom post type -->
            <input type="hidden" name="post_type" value="property">
        </form>
    </div>
</div>

<!-- PROPERTIES GRID -->
<section class="max-w-7xl mx-auto px-6 py-16 md:py-24">
    <div class="mb-12">
        <div class="mb-4">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
                <path d="M19 4L20.4 6.6L23 8L20.4 9.4L19 12L17.6 9.4L15 8L17.6 6.6L19 4Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
        </div>
        <h2 class="font-display text-4xl font-semibold mb-6 text-white">Discover a World of Possibilities</h2>
        <p class="text-muted leading-relaxed max-w-3xl">Our portfolio of properties is as diverse as your dreams. Explore the following categories to find the perfect property that resonates with your vision of home.</p>
    </div>

    <?php if ( have_posts() ) : ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while ( have_posts() ) : the_post();
                get_template_part( 'template-parts/property-card' );
            endwhile; ?>
        </div>

        <div class="mt-16 flex justify-center border-t border-border pt-8">
            <?php
            the_posts_pagination( array(
                'prev_text' => '← Previous',
                'next_text' => 'Next →',
                'class'     => 'pagination flex gap-2',
            ) );
            ?>
        </div>
    <?php else : ?>
        <p class="text-muted text-center py-16">No properties found matching your search.</p>
    <?php endif; ?>
</section>

<!-- LET'S MAKE IT HAPPEN (CONTACT FORM) -->
<section class="max-w-7xl mx-auto px-6 py-16 md:py-24 border-t border-border">
    <div class="mb-12">
        <div class="mb-4">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
                <path d="M19 4L20.4 6.6L23 8L20.4 9.4L19 12L17.6 9.4L15 8L17.6 6.6L19 4Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
        </div>
        <h2 class="font-display text-4xl font-semibold mb-6 text-white">Let's Make it Happen</h2>
        <p class="text-muted leading-relaxed max-w-3xl">Ready to take the first step toward your dream property? Fill out the form below, and our real estate wizards will work their magic to find your perfect match. Don't wait; let's embark on this exciting journey together.</p>
    </div>

    <div class="bg-surface border border-border rounded-2xl p-6 md:p-12">
        <form action="<?php echo esc_url( admin_url('admin-post.php') ); ?>" method="POST" class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            <input type="hidden" name="action" value="submit_property_inquiry">
            <?php wp_nonce_field('property_inquiry_nonce', 'inquiry_nonce'); ?>
            
            <!-- First Name -->
            <div class="lg:col-span-1">
                <label class="block text-white text-sm font-medium mb-3">First Name</label>
                <input type="text" name="first_name" placeholder="Enter First Name" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white placeholder:text-muted focus:outline-none focus:border-primary transition" required>
            </div>
            
            <!-- Last Name -->
            <div class="lg:col-span-1">
                <label class="block text-white text-sm font-medium mb-3">Last Name</label>
                <input type="text" name="last_name" placeholder="Enter Last Name" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white placeholder:text-muted focus:outline-none focus:border-primary transition" required>
            </div>
            
            <!-- Email -->
            <div class="lg:col-span-1">
                <label class="block text-white text-sm font-medium mb-3">Email</label>
                <input type="email" name="email" placeholder="Enter your Email" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white placeholder:text-muted focus:outline-none focus:border-primary transition" required>
            </div>
            
            <!-- Phone -->
            <div class="lg:col-span-1">
                <label class="block text-white text-sm font-medium mb-3">Phone</label>
                <input type="tel" name="phone" placeholder="Enter Phone Number" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white placeholder:text-muted focus:outline-none focus:border-primary transition">
            </div>
            
            <!-- Preferred Location -->
            <div class="lg:col-span-1">
                <label class="block text-white text-sm font-medium mb-3">Preferred Location</label>
                <div class="relative">
                    <select name="location" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white appearance-none focus:outline-none focus:border-primary transition">
                        <option value="" disabled selected>Select Location</option>
                        <option value="New York">New York</option>
                        <option value="London">London</option>
                        <option value="Dubai">Dubai</option>
                    </select>
                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                        <svg class="text-muted" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </div>
                </div>
            </div>
            
            <!-- Property Type -->
            <div class="lg:col-span-1">
                <label class="block text-white text-sm font-medium mb-3">Property Type</label>
                <div class="relative">
                    <select name="property_type" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white appearance-none focus:outline-none focus:border-primary transition">
                        <option value="" disabled selected>Select Property Type</option>
                        <option value="Villa">Villa</option>
                        <option value="Apartment">Apartment</option>
                        <option value="House">House</option>
                    </select>
                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                        <svg class="text-muted" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </div>
                </div>
            </div>
            
            <!-- No. of Bathrooms -->
            <div class="lg:col-span-1">
                <label class="block text-white text-sm font-medium mb-3">No. of Bathrooms</label>
                <div class="relative">
                    <select name="bathrooms" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white appearance-none focus:outline-none focus:border-primary transition">
                        <option value="" disabled selected>Select no. of Bathrooms</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3+">3+</option>
                    </select>
                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                        <svg class="text-muted" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </div>
                </div>
            </div>
            
            <!-- No. of Bedrooms -->
            <div class="lg:col-span-1">
                <label class="block text-white text-sm font-medium mb-3">No. of Bedrooms</label>
                <div class="relative">
                    <select name="bedrooms" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white appearance-none focus:outline-none focus:border-primary transition">
                        <option value="" disabled selected>Select no. of Bedrooms</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4+">4+</option>
                    </select>
                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                        <svg class="text-muted" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </div>
                </div>
            </div>
            
            <!-- Budget -->
            <div class="lg:col-span-2">
                <label class="block text-white text-sm font-medium mb-3">Budget</label>
                <div class="relative">
                    <select name="budget" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white appearance-none focus:outline-none focus:border-primary transition">
                        <option value="" disabled selected>Select Budget</option>
                        <option value="<$500k">< $500k</option>
                        <option value="$500k-$1M">$500k - $1M</option>
                        <option value="$1M+">$1M+</option>
                    </select>
                    <div class="absolute inset-y-0 right-4 flex items-center pointer-events-none">
                        <svg class="text-muted" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 9l6 6 6-6"></path></svg>
                    </div>
                </div>
            </div>
            
            <!-- Preferred Contact Method -->
            <div class="lg:col-span-2">
                <label class="block text-white text-sm font-medium mb-3">Preferred Contact Method</label>
                <div class="grid grid-cols-2 gap-4">
                    <label class="bg-bg border border-border rounded-lg px-4 py-3 flex items-center gap-3 cursor-pointer hover:border-primary transition group relative">
                        <div class="text-muted group-hover:text-primary transition">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
                        </div>
                        <input type="radio" name="contact_method" value="phone" class="peer absolute opacity-0 w-0 h-0">
                        <span class="text-white text-sm">Enter Your Number</span>
                        <div class="ml-auto w-4 h-4 rounded-full border border-border peer-checked:border-primary flex items-center justify-center">
                            <div class="w-2 h-2 rounded-full bg-primary opacity-0 peer-checked:opacity-100 transition-opacity"></div>
                        </div>
                    </label>
                    <label class="bg-bg border border-border rounded-lg px-4 py-3 flex items-center gap-3 cursor-pointer hover:border-primary transition group relative">
                        <div class="text-muted group-hover:text-primary transition">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
                        </div>
                        <input type="radio" name="contact_method" value="email" class="peer absolute opacity-0 w-0 h-0" checked>
                        <span class="text-white text-sm">Enter Your Email</span>
                        <div class="ml-auto w-4 h-4 rounded-full border border-border peer-checked:border-primary flex items-center justify-center">
                            <div class="w-2 h-2 rounded-full bg-primary opacity-0 peer-checked:opacity-100 transition-opacity"></div>
                        </div>
                    </label>
                </div>
            </div>
            
            <!-- Message -->
            <div class="lg:col-span-4">
                <label class="block text-white text-sm font-medium mb-3">Message</label>
                <textarea name="message" rows="5" placeholder="Enter your Message here" class="w-full bg-bg border border-border rounded-lg px-4 py-3 text-white placeholder:text-muted focus:outline-none focus:border-primary transition" required></textarea>
            </div>
            
            <!-- Terms & Submit -->
            <div class="lg:col-span-4 flex flex-col md:flex-row items-center justify-between gap-6 pt-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="terms" required class="w-5 h-5 rounded border-border bg-bg text-primary focus:ring-primary focus:ring-offset-0">
                    <span class="text-muted text-sm">I agree with <a href="#" class="text-white hover:text-primary underline">Terms of Use</a> and <a href="#" class="text-white hover:text-primary underline">Privacy Policy</a></span>
                </label>
                <button type="submit" class="w-full md:w-auto bg-primary text-white px-8 py-3 rounded-xl font-medium hover:bg-primary-light transition">
                    Send Your Message
                </button>
            </div>
        </form>
    </div>
</section>

<!-- CTA SECTION -->
<section class="max-w-7xl mx-auto px-6 py-24 border-y border-border">
    <div class="flex flex-col md:flex-row items-center justify-between gap-8 bg-surface p-10 md:p-16 rounded-2xl relative overflow-hidden">
        <div class="absolute inset-0 bg-primary/5"></div>
        <div class="relative z-10 max-w-3xl">
            <h2 class="font-display text-3xl md:text-5xl font-semibold mb-4 text-white">Start Your Real Estate Journey Today</h2>
            <p class="text-muted text-sm md:text-base leading-relaxed">Your dream property is just a click away. Whether you're looking for a new home, a strategic investment, or expert real estate advice, Estatein is here to assist you every step of the way.</p>
        </div>
        <div class="relative z-10 shrink-0 w-full md:w-auto">
            <a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>" class="block text-center px-6 py-3 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-light transition">
                Explore Properties
            </a>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('property-search-input');
    const searchResults = document.getElementById('property-search-results');
    
    if (searchInput && searchResults) {
        let debounceTimer;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            const query = this.value.trim();
            
            if (query.length < 2) {
                searchResults.classList.add('hidden');
                return;
            }
            
            searchResults.innerHTML = '<div class="px-4 py-4 text-muted text-sm flex items-center gap-2"><svg class="animate-spin h-4 w-4 text-primary" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Searching...</div>';
            searchResults.classList.remove('hidden');
            
            debounceTimer = setTimeout(() => {
                fetch(`<?php echo esc_url(rest_url('wp/v2/property')); ?>?search=${encodeURIComponent(query)}&_fields=id,title,link`)
                    .then(res => res.json())
                    .then(data => {
                        searchResults.innerHTML = '';
                        if (data.length > 0) {
                            data.forEach(post => {
                                const a = document.createElement('a');
                                a.href = post.link;
                                a.className = 'block px-4 py-4 hover:bg-bg transition text-white hover:text-primary';
                                a.innerHTML = post.title.rendered;
                                searchResults.appendChild(a);
                            });
                        } else {
                            searchResults.innerHTML = '<div class="px-4 py-4 text-muted text-sm">No properties found matching "' + query + '".</div>';
                        }
                    })
                    .catch(err => {
                        searchResults.innerHTML = '<div class="px-4 py-4 text-red-500 text-sm">An error occurred while searching.</div>';
                    });
            }, 300);
        });
        
        document.addEventListener('click', function(e) {
            if (!searchInput.contains(e.target) && !searchResults.contains(e.target)) {
                searchResults.classList.add('hidden');
            }
        });
    }
});
</script>

<?php get_footer(); ?>
