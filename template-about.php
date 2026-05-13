<?php
/**
 * Template Name: About Us
 */
get_header();

$assets_dir = get_template_directory_uri() . '/assets/images';
?>

<!-- OUR JOURNEY -->
<section class="max-w-7xl mx-auto px-6 py-16 md:py-24">
    <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <!-- Left: Text and Stats -->
        <div>
            <div class="mb-4">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M19 4L20.4 6.6L23 8L20.4 9.4L19 12L17.6 9.4L15 8L17.6 6.6L19 4Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
            </div>
            <h2 class="font-display text-4xl md:text-5xl font-semibold mb-6 text-white">Our Journey</h2>
            <p class="text-muted leading-relaxed mb-12">Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary. Over the years, we've expanded our reach, forged valuable partnerships, and gained the trust of countless clients.</p>
            
            <!-- Stats -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
                <div class="bg-surface border border-border p-6 rounded-2xl">
                    <p class="font-display text-3xl md:text-4xl font-bold mb-2 text-white">200+</p>
                    <p class="text-muted text-sm">Happy Customers</p>
                </div>
                <div class="bg-surface border border-border p-6 rounded-2xl">
                    <p class="font-display text-3xl md:text-4xl font-bold mb-2 text-white">10k+</p>
                    <p class="text-muted text-sm">Properties For Clients</p>
                </div>
                <div class="col-span-2 md:col-span-1 bg-surface border border-border p-6 rounded-2xl">
                    <p class="font-display text-3xl md:text-4xl font-bold mb-2 text-white">16+</p>
                    <p class="text-muted text-sm">Years of Experience</p>
                </div>
            </div>
        </div>

        <!-- Right: Image -->
        <div class="bg-surface border border-border rounded-2xl overflow-hidden">
            <img src="<?php echo esc_url($assets_dir . '/about_journey.png'); ?>" alt="Our Journey" class="w-full h-full object-cover lg:h-[600px]">
        </div>
    </div>
</section>

<!-- OUR VALUES -->
<section class="max-w-7xl mx-auto px-6 py-16 md:py-24 border-t border-border">
    <div class="grid lg:grid-cols-12 gap-12 lg:gap-16 items-start">
        <div class="lg:col-span-4">
            <div class="mb-4">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
                    <path d="M19 4L20.4 6.6L23 8L20.4 9.4L19 12L17.6 9.4L15 8L17.6 6.6L19 4Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
                </svg>
            </div>
            <h2 class="font-display text-4xl font-semibold mb-6 text-white">Our Values</h2>
            <p class="text-muted leading-relaxed">Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary.</p>
        </div>
        
        <div class="lg:col-span-8 bg-surface border border-border rounded-2xl overflow-hidden">
            <div class="grid sm:grid-cols-2">
                <!-- Trust -->
                <div class="p-8 border-b sm:border-r border-border">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full border border-primary/20 bg-bg flex items-center justify-center text-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/></svg>
                        </div>
                        <h4 class="text-white font-medium text-lg">Trust</h4>
                    </div>
                    <p class="text-muted text-sm leading-relaxed">Trust is the cornerstone of every successful real estate transaction.</p>
                </div>
                <!-- Excellence -->
                <div class="p-8 border-b border-border">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full border border-primary/20 bg-bg flex items-center justify-center text-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                        </div>
                        <h4 class="text-white font-medium text-lg">Excellence</h4>
                    </div>
                    <p class="text-muted text-sm leading-relaxed">We set the bar high for ourselves. From the properties we list to the services we provide.</p>
                </div>
                <!-- Client-Centric -->
                <div class="p-8 border-b sm:border-b-0 sm:border-r border-border">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full border border-primary/20 bg-bg flex items-center justify-center text-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                        </div>
                        <h4 class="text-white font-medium text-lg">Client-Centric</h4>
                    </div>
                    <p class="text-muted text-sm leading-relaxed">Your dreams and needs are at the center of our universe. We listen, understand.</p>
                </div>
                <!-- Our Commitment -->
                <div class="p-8">
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 rounded-full border border-primary/20 bg-bg flex items-center justify-center text-primary">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 .587l3.668 7.568 8.332 1.151-6.064 5.828 1.48 8.279-7.416-3.967-7.417 3.967 1.481-8.279-6.064-5.828 8.332-1.151z"/></svg>
                        </div>
                        <h4 class="text-white font-medium text-lg">Our Commitment</h4>
                    </div>
                    <p class="text-muted text-sm leading-relaxed">We are dedicated to providing you with the highest level of service, professionalism.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- OUR ACHIEVEMENTS -->
<section class="max-w-7xl mx-auto px-6 py-16 md:py-24 border-t border-border">
    <div class="max-w-3xl mb-12">
        <div class="mb-4">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
                <path d="M19 4L20.4 6.6L23 8L20.4 9.4L19 12L17.6 9.4L15 8L17.6 6.6L19 4Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
        </div>
        <h2 class="font-display text-4xl font-semibold mb-6 text-white">Our Achievements</h2>
        <p class="text-muted leading-relaxed">Our story is one of continuous growth and evolution. We started as a small team with big dreams, determined to create a real estate platform that transcended the ordinary.</p>
    </div>
    
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-surface border border-border rounded-2xl p-8">
            <h4 class="text-white font-medium text-xl mb-4">3+ Years of Excellence</h4>
            <p class="text-muted text-sm leading-relaxed">With over 3 years in the industry, we've amassed a wealth of knowledge and experience.</p>
        </div>
        <div class="bg-surface border border-border rounded-2xl p-8">
            <h4 class="text-white font-medium text-xl mb-4">Happy Clients</h4>
            <p class="text-muted text-sm leading-relaxed">Our greatest achievement is the satisfaction of our clients. Their success stories fuel our passion for what we do.</p>
        </div>
        <div class="bg-surface border border-border rounded-2xl p-8">
            <h4 class="text-white font-medium text-xl mb-4">Industry Recognition</h4>
            <p class="text-muted text-sm leading-relaxed">We've earned the respect of our peers and industry leaders, with accolades and awards that reflect our commitment to excellence.</p>
        </div>
    </div>
</section>

<!-- NAVIGATING -->
<section class="max-w-7xl mx-auto px-6 py-16 md:py-24 border-t border-border">
    <div class="max-w-3xl mb-12">
        <div class="mb-4">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2L14.8 9.2L22 12L14.8 14.8L12 22L9.2 14.8L2 12L9.2 9.2L12 2Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
                <path d="M19 4L20.4 6.6L23 8L20.4 9.4L19 12L17.6 9.4L15 8L17.6 6.6L19 4Z" fill="#333" stroke="#fff" stroke-width="1.5" stroke-linejoin="round"/>
            </svg>
        </div>
        <h2 class="font-display text-4xl font-semibold mb-6 text-white">Navigating the Estatein Experience</h2>
        <p class="text-muted leading-relaxed">At Estatein, we've designed a straightforward process to help you find and purchase your dream property with ease. Here's a step-by-step guide to how it all works.</p>
    </div>
    
    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php 
        $steps = [
            ['Discover a World of Possibilities', 'Your journey begins with exploring our carefully curated property listings. Use our intuitive search tools to filter properties based on your preferences, including location, type, size, and budget.'],
            ['Narrowing Down Your Choices', 'Once you\'ve found properties that catch your eye, save them to your account or make a shortlist. This allows you to compare and revisit your favorites as you make your decision.'],
            ['Personalized Guidance', 'Have questions about a property or need more information? Our dedicated team of real estate experts is just a call or message away.'],
            ['See It For Yourself', 'Arrange viewings of the properties you\'re interested in. We\'ll coordinate with the property owners and accompany you to ensure you get a firsthand look at your potential new home.'],
            ['Making Informed Decisions', 'Before making an offer, our team will assist you with due diligence, including property inspections, legal checks, and market analysis. We want you to be fully informed and confident in your choice.'],
            ['Getting the Best Deal', 'We\'ll help you negotiate the best terms and prepare your offer. Our goal is to secure the property at the right price and on favorable terms.'],
        ];
        
        foreach($steps as $index => $step): 
            $num = str_pad($index + 1, 2, '0', STR_PAD_LEFT);
        ?>
        <div class="bg-surface border border-border rounded-2xl overflow-hidden">
            <div class="border-b border-border relative">
                <div class="absolute left-0 top-0 bottom-0 w-1 bg-primary"></div>
                <div class="absolute inset-0 bg-gradient-to-r from-primary/10 to-transparent"></div>
                <p class="relative text-white font-medium text-sm p-4 pl-6">Step <?php echo $num; ?></p>
            </div>
            <div class="p-6 md:p-8">
                <h4 class="text-white font-medium text-lg mb-4"><?php echo $step[0]; ?></h4>
                <p class="text-muted text-sm leading-relaxed"><?php echo $step[1]; ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- TEAM -->
<section class="max-w-7xl mx-auto px-6 py-16 md:py-24 border-t border-border">
    <div class="max-w-3xl mb-12">
        <div class="flex items-center gap-2 mb-4">
            <span class="text-muted">✨</span>
            <p class="text-muted text-sm font-medium">Meet the Estatein Team</p>
        </div>
        <h2 class="font-display text-3xl font-semibold mb-6 text-white">At Estatein, our success is driven by the dedication and expertise of our team. Get to know the people behind our mission to make your real estate dreams a reality.</h2>
    </div>
    
    <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php 
        $team_query = new WP_Query([
            'post_type' => 'team_member',
            'posts_per_page' => -1
        ]);

        if ($team_query->have_posts()) :
            while ($team_query->have_posts()) : $team_query->the_post();
                $role = function_exists('get_field') ? get_field('role') : '';
                $img_url = get_the_post_thumbnail_url(get_the_ID(), 'large');
                if (!$img_url) $img_url = 'https://ui-avatars.com/api/?name='.urlencode(get_the_title()).'&background=262626&color=fff';
        ?>
        <div class="bg-surface border border-border rounded-2xl p-6 text-center group hover:border-primary/50 transition">
            <div class="aspect-[4/5] rounded-xl overflow-hidden mb-6 relative">
                <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-primary text-white rounded-full p-2.5 opacity-0 group-hover:opacity-100 transition shadow-lg translate-y-4 group-hover:translate-y-0">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                </div>
            </div>
            <h4 class="text-white font-display font-medium text-lg mb-1"><?php the_title(); ?></h4>
            <p class="text-muted text-sm mb-6"><?php echo esc_html($role); ?></p>
            <button class="w-full bg-bg border border-border hover:border-primary transition text-white px-4 py-3 rounded-lg text-sm flex items-center justify-center gap-2">
                Say Hello <span>👋</span>
            </button>
        </div>
        <?php 
            endwhile;
            wp_reset_postdata();
        else :
            $team = [
                ['team_max.png', 'Max Mitchell', 'Founder'],
                ['team_sarah.png', 'Sarah Johnson', 'Chief Real Estate Officer'],
                ['team_david.png', 'David Brown', 'Head of Property Management'],
                ['team_michael.png', 'Michael Turner', 'Legal Counsel'],
            ];
            foreach($team as $member):
        ?>
        <div class="bg-surface border border-border rounded-2xl p-6 text-center group hover:border-primary/50 transition">
            <div class="aspect-[4/5] rounded-xl overflow-hidden mb-6 relative">
                <img src="<?php echo esc_url($assets_dir . '/' . $member[0]); ?>" alt="<?php echo esc_attr($member[1]); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <div class="absolute bottom-4 left-1/2 -translate-x-1/2 bg-primary text-white rounded-full p-2.5 opacity-0 group-hover:opacity-100 transition shadow-lg translate-y-4 group-hover:translate-y-0">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M24 4.557c-.883.392-1.832.656-2.828.775 1.017-.609 1.798-1.574 2.165-2.724-.951.564-2.005.974-3.127 1.195-.897-.957-2.178-1.555-3.594-1.555-3.179 0-5.515 2.966-4.797 6.045-4.091-.205-7.719-2.165-10.148-5.144-1.29 2.213-.669 5.108 1.523 6.574-.806-.026-1.566-.247-2.229-.616-.054 2.281 1.581 4.415 3.949 4.89-.693.188-1.452.232-2.224.084.626 1.956 2.444 3.379 4.6 3.419-2.07 1.623-4.678 2.348-7.29 2.04 2.179 1.397 4.768 2.212 7.548 2.212 9.142 0 14.307-7.721 13.995-14.646.962-.695 1.797-1.562 2.457-2.549z"/></svg>
                </div>
            </div>
            <h4 class="text-white font-display font-medium text-lg mb-1"><?php echo $member[1]; ?></h4>
            <p class="text-muted text-sm mb-6"><?php echo $member[2]; ?></p>
            <button class="w-full bg-bg border border-border hover:border-primary transition text-white px-4 py-3 rounded-lg text-sm flex items-center justify-center gap-2">
                Say Hello <span>👋</span>
            </button>
        </div>
        <?php 
            endforeach;
        endif; 
        ?>
    </div>
</section>

<!-- VALUED CLIENTS -->
<section class="max-w-7xl mx-auto px-6 py-16 md:py-24 border-t border-border">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-8">
        <div class="max-w-3xl">
            <div class="flex items-center gap-2 mb-4">
                <span class="text-muted">✨</span>
                <p class="text-muted text-sm font-medium">Our Valued Clients</p>
            </div>
            <h2 class="font-display text-3xl font-semibold mb-6 text-white">At Estatein, we have had the privilege of working with a diverse range of clients across various industries. Here are some of the clients we've had the pleasure of serving.</h2>
        </div>
        <div class="flex gap-2">
            <button class="p-3 border border-border rounded-full hover:bg-border transition text-white">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button class="p-3 border border-border rounded-full hover:bg-border transition text-white">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18l6-6-6-6"/></svg>
            </button>
        </div>
    </div>
    
    <div class="grid md:grid-cols-2 gap-6 mb-8">
        <!-- Client 1 -->
        <div class="bg-surface border border-border rounded-2xl p-8">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <p class="text-muted text-xs mb-1">Since 2019</p>
                    <h4 class="text-white font-display text-2xl font-semibold">ABC Corporation</h4>
                </div>
                <button class="bg-bg border border-border hover:border-primary transition text-white px-4 py-2 rounded-lg text-sm">Visit Website</button>
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-8">
                <div>
                    <p class="text-muted text-xs mb-1 flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg> Domain</p>
                    <p class="text-white font-medium">Commercial Real Estate</p>
                </div>
                <div class="border-l border-border pl-4">
                    <p class="text-muted text-xs mb-1 flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg> Category</p>
                    <p class="text-white font-medium">Luxury Home Development</p>
                </div>
            </div>
            
            <div class="bg-bg border border-border p-6 rounded-xl">
                <p class="text-muted text-sm mb-4">What They Said 💬</p>
                <p class="text-white text-sm leading-relaxed">Estatein's expertise in finding the perfect office space for our expanding operations was invaluable. They truly understood our business needs.</p>
            </div>
        </div>
        
        <!-- Client 2 -->
        <div class="bg-surface border border-border rounded-2xl p-8">
            <div class="flex justify-between items-start mb-8">
                <div>
                    <p class="text-muted text-xs mb-1">Since 2018</p>
                    <h4 class="text-white font-display text-2xl font-semibold">GreenTech Enterprises</h4>
                </div>
                <button class="bg-bg border border-border hover:border-primary transition text-white px-4 py-2 rounded-lg text-sm">Visit Website</button>
            </div>
            
            <div class="grid grid-cols-2 gap-4 mb-8">
                <div>
                    <p class="text-muted text-xs mb-1 flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg> Domain</p>
                    <p class="text-white font-medium">Commercial Real Estate</p>
                </div>
                <div class="border-l border-border pl-4">
                    <p class="text-muted text-xs mb-1 flex items-center gap-2"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg> Category</p>
                    <p class="text-white font-medium">Retail Space</p>
                </div>
            </div>
            
            <div class="bg-bg border border-border p-6 rounded-xl">
                <p class="text-muted text-sm mb-4">What They Said 💬</p>
                <p class="text-white text-sm leading-relaxed">Estatein's ability to identify prime retail locations helped us expand our brand presence. They are a trusted partner in our growth.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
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

<?php get_footer(); ?>
