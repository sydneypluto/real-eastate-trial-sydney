<?php get_header(); ?>

<!-- HERO SECTION -->
<section class="max-w-7xl mx-auto px-6 py-12 lg:py-20 grid lg:grid-cols-2 gap-12 items-center">
    <div>
        <h1 class="font-display text-4xl md:text-5xl lg:text-6xl font-semibold leading-tight mb-6">
            Discover Your Dream Property with Estatein
        </h1>
        <p class="text-muted text-base md:text-lg mb-10 leading-relaxed">
            Your journey to finding the perfect property begins here. Explore our listings to find the home that matches your dreams.
        </p>
        <div class="flex flex-col md:flex-row flex-wrap gap-4 mb-12">
            <a href="#" class="w-full md:w-auto text-center px-6 py-3 border border-border bg-surface text-white rounded-lg text-sm font-medium hover:bg-card transition">
                Learn More
            </a>
            <a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>" class="w-full md:w-auto text-center px-6 py-3 bg-primary text-white rounded-lg text-sm font-medium hover:bg-primary-light transition">
                Browse Properties
            </a>
        </div>
        
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 md:gap-6">
            <div class="bg-surface border border-border p-5 rounded-xl">
                <p class="font-display text-2xl md:text-3xl font-bold mb-1 text-white">200+</p>
                <p class="text-muted text-xs md:text-sm">Happy Customers</p>
            </div>
            <div class="bg-surface border border-border p-5 rounded-xl">
                <p class="font-display text-2xl md:text-3xl font-bold mb-1 text-white">10k+</p>
                <p class="text-muted text-xs md:text-sm">Properties For Clients</p>
            </div>
            <div class="col-span-2 md:col-span-1 bg-surface border border-border p-5 rounded-xl">
                <p class="font-display text-2xl md:text-3xl font-bold mb-1 text-white">16+</p>
                <p class="text-muted text-xs md:text-sm">Years of Experience</p>
            </div>
        </div>
    </div>
    <div class="relative">
        <div class="rounded-2xl overflow-hidden border border-border bg-surface relative z-10">
            <!-- Using a placeholder for the building image from the figma -->
            <img src="https://images.unsplash.com/photo-1545324418-cc1a3fa10c00?w=800&q=80" alt="Estatein Building" class="w-full h-auto object-cover aspect-[4/5] opacity-80 mix-blend-screen" />
        </div>
        <!-- Circular badge -->
        <div class="absolute -left-12 top-24 w-32 h-32 rounded-full border border-border bg-bg flex items-center justify-center z-20">
            <svg class="w-full h-full text-white absolute inset-0" viewBox="0 0 100 100">
                <path id="curve" d="M 50, 50 m -35, 0 a 35,35 0 1,1 70,0 a 35,35 0 1,1 -70,0" fill="transparent" />
                <text class="text-[10px] uppercase tracking-widest font-medium" fill="currentColor">
                    <textPath href="#curve" startOffset="0%">Discover Your Dream Property</textPath>
                </text>
            </svg>
            <div class="w-12 h-12 rounded-full bg-card flex items-center justify-center">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M12 5l7 7-7 7"/></svg>
            </div>
        </div>
    </div>
</section>

<!-- FEATURE STRIP -->
<section class="max-w-7xl mx-auto px-6 pb-24">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-surface border border-border p-6 rounded-xl text-center group cursor-pointer hover:bg-card transition relative">
            <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
            </div>
            <div class="w-12 h-12 mx-auto bg-bg border border-border rounded-full flex items-center justify-center mb-4 text-primary">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path><polyline points="9 22 9 12 15 12 15 22"></polyline></svg>
            </div>
            <p class="font-medium text-sm text-white">Find Your Dream Home</p>
        </div>
        <!-- Card 2 -->
        <div class="bg-surface border border-border p-6 rounded-xl text-center group cursor-pointer hover:bg-card transition relative">
            <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
            </div>
            <div class="w-12 h-12 mx-auto bg-bg border border-border rounded-full flex items-center justify-center mb-4 text-primary">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path></svg>
            </div>
            <p class="font-medium text-sm text-white">Unlock Property Value</p>
        </div>
        <!-- Card 3 -->
        <div class="bg-surface border border-border p-6 rounded-xl text-center group cursor-pointer hover:bg-card transition relative">
            <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
            </div>
            <div class="w-12 h-12 mx-auto bg-bg border border-border rounded-full flex items-center justify-center mb-4 text-primary">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
            </div>
            <p class="font-medium text-sm text-white">Effortless Property Management</p>
        </div>
        <!-- Card 4 -->
        <div class="bg-surface border border-border p-6 rounded-xl text-center group cursor-pointer hover:bg-card transition relative">
            <div class="absolute top-4 right-4 opacity-0 group-hover:opacity-100 transition">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#666" stroke-width="2"><path d="M7 17L17 7M17 7H7M17 7V17"/></svg>
            </div>
            <div class="w-12 h-12 mx-auto bg-bg border border-border rounded-full flex items-center justify-center mb-4 text-primary">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
            </div>
            <p class="font-medium text-sm text-white">Smart Investments, Informed Decisions</p>
        </div>
    </div>
</section>

<!-- FEATURED PROPERTIES -->
<section class="max-w-7xl mx-auto px-6 py-24 border-t border-border">
    <div class="flex items-end justify-between mb-12">
        <div class="max-w-2xl">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-muted">✨</span>
                <p class="text-muted text-sm font-medium">Featured Properties</p>
            </div>
            <h2 class="font-display text-3xl md:text-4xl font-semibold mb-4 text-white">Explore our handpicked selection of featured properties. Each listing offers a glimpse into exceptional homes and investments available through Estatein.</h2>
        </div>
        <a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>" class="hidden md:inline-block px-5 py-2.5 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-surface transition">
            View All Properties
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $featured = new WP_Query( array(
            'post_type'      => 'property',
            'posts_per_page' => 3,
            'meta_query'     => array( array( 'key' => 'featured', 'value' => '1' ) ),
        ) );

        if ( ! $featured->have_posts() ) {
            wp_reset_postdata();
            $featured = new WP_Query( array( 'post_type' => 'property', 'posts_per_page' => 3 ) );
        }

        if ( $featured->have_posts() ) :
            while ( $featured->have_posts() ) : $featured->the_post();
                get_template_part( 'template-parts/property-card' );
            endwhile;
            wp_reset_postdata();
        else :
            echo '<p class="text-muted col-span-3">No properties yet — add some via the WordPress admin.</p>';
        endif;
        ?>
    </div>
    
    <!-- Mobile View All Button -->
    <div class="mt-8 md:hidden text-center">
        <a href="<?php echo esc_url( get_post_type_archive_link( 'property' ) ); ?>" class="inline-block w-full px-5 py-3 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-surface transition">
            View All Properties
        </a>
    </div>
</section>

<!-- TESTIMONIALS -->
<section class="max-w-7xl mx-auto px-6 py-24 border-t border-border">
    <div class="flex items-end justify-between mb-12">
        <div class="max-w-2xl">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-muted">✨</span>
                <p class="text-muted text-sm font-medium">What Our Clients Say</p>
            </div>
            <h2 class="font-display text-3xl md:text-4xl font-semibold mb-4 text-white">Read the success stories and heartfelt testimonials from our valued clients. Discover why they chose Estatein for their real estate needs.</h2>
        </div>
        <a href="#" class="hidden md:inline-block px-5 py-2.5 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-surface transition">
            View All Testimonials
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $test_query = new WP_Query([
            'post_type' => 'testimonial',
            'posts_per_page' => 3
        ]);

        if ($test_query->have_posts()) :
            while ($test_query->have_posts()) : $test_query->the_post();
                $location = function_exists('get_field') ? get_field('author_location') : '';
                $rating = function_exists('get_field') ? (int) get_field('rating') : 5;
                if (!$rating) $rating = 5;
                $img_url = get_the_post_thumbnail_url(get_the_ID(), 'thumbnail');
                if (!$img_url) $img_url = 'https://ui-avatars.com/api/?name='.urlencode(get_the_title()).'&background=262626&color=fff';
        ?>
        <div class="bg-surface border border-border rounded-xl p-8">
            <div class="flex gap-1 mb-4 text-yellow-500">
                <?php for($i=0; $i<$rating; $i++): ?>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <?php endfor; ?>
            </div>
            <h3 class="font-display text-xl font-semibold text-white mb-2"><?php the_title(); ?></h3>
            <div class="text-muted text-sm leading-relaxed mb-6"><?php the_content(); ?></div>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-card rounded-full overflow-hidden">
                    <img src="<?php echo esc_url($img_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="text-white font-medium"><?php echo esc_html(get_the_title()); ?></p>
                    <p class="text-muted text-xs"><?php echo esc_html($location); ?></p>
                </div>
            </div>
        </div>
        <?php 
            endwhile;
            wp_reset_postdata();
        else :
        ?>
        <!-- Testimonial 1 -->
        <div class="bg-surface border border-border rounded-xl p-8">
            <div class="flex gap-1 mb-4 text-yellow-500">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </div>
            <h3 class="font-display text-xl font-semibold text-white mb-2">Exceptional Service!</h3>
            <p class="text-muted text-sm leading-relaxed mb-6">Our experience with Estatein was outstanding. Their team's dedication and professionalism made finding our dream home a breeze. Highly recommended!</p>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-card rounded-full overflow-hidden">
                    <img src="https://ui-avatars.com/api/?name=Wade+Warren&background=262626&color=fff" alt="Wade Warren" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="text-white font-medium">Wade Warren</p>
                    <p class="text-muted text-xs">USA, California</p>
                </div>
            </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="bg-surface border border-border rounded-xl p-8">
            <div class="flex gap-1 mb-4 text-yellow-500">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </div>
            <h3 class="font-display text-xl font-semibold text-white mb-2">Efficient and Reliable</h3>
            <p class="text-muted text-sm leading-relaxed mb-6">Estatein provided us with top-notch service. They helped us sell our property quickly and at a great price. We couldn't be happier with the results.</p>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-card rounded-full overflow-hidden">
                    <img src="https://ui-avatars.com/api/?name=Emelie+Thomson&background=262626&color=fff" alt="Emelie Thomson" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="text-white font-medium">Emelie Thomson</p>
                    <p class="text-muted text-xs">USA, Florida</p>
                </div>
            </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="bg-surface border border-border rounded-xl p-8">
            <div class="flex gap-1 mb-4 text-yellow-500">
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                <svg class="w-5 h-5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            </div>
            <h3 class="font-display text-xl font-semibold text-white mb-2">Trusted Advisors</h3>
            <p class="text-muted text-sm leading-relaxed mb-6">The Estatein team guided us through the entire buying process. Their knowledge and commitment to our needs were impressive. Thank you for your support!</p>
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-card rounded-full overflow-hidden">
                    <img src="https://ui-avatars.com/api/?name=John+Mans&background=262626&color=fff" alt="John Mans" class="w-full h-full object-cover">
                </div>
                <div>
                    <p class="text-white font-medium">John Mans</p>
                    <p class="text-muted text-xs">USA, Nevada</p>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</section>

<!-- FAQ -->
<section class="max-w-7xl mx-auto px-6 py-24 border-t border-border">
    <div class="flex items-end justify-between mb-12">
        <div class="max-w-2xl">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-muted">✨</span>
                <p class="text-muted text-sm font-medium">Frequently Asked Questions</p>
            </div>
            <h2 class="font-display text-3xl md:text-4xl font-semibold mb-4 text-white">Find answers to common questions about Estatein's services, property listings, and the real estate process.</h2>
        </div>
        <a href="#" class="hidden md:inline-block px-5 py-2.5 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-surface transition">
            View All FAQ's
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- FAQ 1 -->
        <div class="bg-surface border border-border rounded-xl p-8">
            <h3 class="font-display text-xl font-semibold text-white mb-4">How do I search for properties on Estatein?</h3>
            <p class="text-muted text-sm leading-relaxed mb-6">Learn how to use our user-friendly search tools to find properties that match your criteria.</p>
            <a href="#" class="inline-block px-4 py-2 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-border transition">Read More</a>
        </div>
        <!-- FAQ 2 -->
        <div class="bg-surface border border-border rounded-xl p-8">
            <h3 class="font-display text-xl font-semibold text-white mb-4">What documents do I need to sell my property?</h3>
            <p class="text-muted text-sm leading-relaxed mb-6">Find out about the necessary documentation for listing your property with us.</p>
            <a href="#" class="inline-block px-4 py-2 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-border transition">Read More</a>
        </div>
        <!-- FAQ 3 -->
        <div class="bg-surface border border-border rounded-xl p-8">
            <h3 class="font-display text-xl font-semibold text-white mb-4">How can I contact an Estatein agent?</h3>
            <p class="text-muted text-sm leading-relaxed mb-6">Discover the different ways you can get in touch with our experienced agents.</p>
            <a href="#" class="inline-block px-4 py-2 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-border transition">Read More</a>
        </div>
    </div>
</section>

<!-- LATEST BLOG POSTS -->
<section class="max-w-7xl mx-auto px-6 py-24 border-t border-border">
    <div class="flex items-end justify-between mb-12">
        <div class="max-w-2xl">
            <div class="flex items-center gap-2 mb-2">
                <span class="text-muted">✨</span>
                <p class="text-muted text-sm font-medium">From Our Blog</p>
            </div>
            <h2 class="font-display text-3xl md:text-4xl font-semibold mb-4 text-white">Latest Real Estate Insights</h2>
        </div>
        <a href="#" class="hidden md:inline-block px-5 py-2.5 bg-card border border-border rounded-lg text-white text-sm font-medium hover:bg-surface transition">
            View All Articles
        </a>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php
        $blog_query = new WP_Query([
            'post_type' => 'post',
            'posts_per_page' => 3
        ]);

        if ($blog_query->have_posts()) :
            while ($blog_query->have_posts()) : $blog_query->the_post();
        ?>
        <div class="bg-surface border border-border rounded-xl p-6 group cursor-pointer hover:border-primary/50 transition flex flex-col">
            <div class="aspect-video rounded-lg overflow-hidden mb-6">
                <?php if(has_post_thumbnail()): ?>
                    <img src="<?php the_post_thumbnail_url('medium_large'); ?>" alt="<?php the_title_attribute(); ?>" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <?php else: ?>
                    <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=500&q=80" alt="Placeholder" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                <?php endif; ?>
            </div>
            <div class="flex gap-2 mb-4">
                <?php 
                $categories = get_the_category();
                if($categories) {
                    foreach(array_slice($categories, 0, 2) as $category) {
                        echo '<span class="px-3 py-1 bg-card border border-border rounded-full text-xs text-white">' . esc_html($category->name) . '</span>';
                    }
                }
                ?>
            </div>
            <h3 class="font-display text-xl font-semibold text-white mb-3 group-hover:text-primary transition"><?php the_title(); ?></h3>
            <p class="text-muted text-sm leading-relaxed mb-6 flex-grow"><?php echo wp_trim_words(get_the_excerpt(), 15); ?></p>
            <div class="border-t border-border pt-4 mt-auto">
                <a href="<?php the_permalink(); ?>" class="text-white text-sm font-medium hover:text-primary transition inline-flex items-center gap-2">
                    Read Article <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
        <?php 
            endwhile;
            wp_reset_postdata();
        else :
        ?>
        <!-- Placeholder 1 -->
        <div class="bg-surface border border-border rounded-xl p-6 group cursor-pointer hover:border-primary/50 transition flex flex-col">
            <div class="aspect-video rounded-lg overflow-hidden mb-6">
                <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=500&q=80" alt="Blog 1" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>
            <div class="flex gap-2 mb-4">
                <span class="px-3 py-1 bg-card border border-border rounded-full text-xs text-white">Market Trends</span>
            </div>
            <h3 class="font-display text-xl font-semibold text-white mb-3 group-hover:text-primary transition">Top 10 Emerging Real Estate Markets in 2024</h3>
            <p class="text-muted text-sm leading-relaxed mb-6 flex-grow">Discover which cities are seeing the highest growth and where you should consider investing next year.</p>
            <div class="border-t border-border pt-4 mt-auto">
                <a href="#" class="text-white text-sm font-medium hover:text-primary transition inline-flex items-center gap-2">
                    Read Article <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
        <!-- Placeholder 2 -->
        <div class="bg-surface border border-border rounded-xl p-6 group cursor-pointer hover:border-primary/50 transition flex flex-col">
            <div class="aspect-video rounded-lg overflow-hidden mb-6">
                <img src="https://images.unsplash.com/photo-1512917774080-9991f1c4c750?w=500&q=80" alt="Blog 2" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>
            <div class="flex gap-2 mb-4">
                <span class="px-3 py-1 bg-card border border-border rounded-full text-xs text-white">Tips & Guides</span>
            </div>
            <h3 class="font-display text-xl font-semibold text-white mb-3 group-hover:text-primary transition">How to Maximize Your Property's Value Before Selling</h3>
            <p class="text-muted text-sm leading-relaxed mb-6 flex-grow">Simple renovations and staging tips that can increase your home's asking price by up to 15%.</p>
            <div class="border-t border-border pt-4 mt-auto">
                <a href="#" class="text-white text-sm font-medium hover:text-primary transition inline-flex items-center gap-2">
                    Read Article <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
        <!-- Placeholder 3 -->
        <div class="bg-surface border border-border rounded-xl p-6 group cursor-pointer hover:border-primary/50 transition flex flex-col">
            <div class="aspect-video rounded-lg overflow-hidden mb-6">
                <img src="https://images.unsplash.com/photo-1560518883-ce09059eeffa?w=500&q=80" alt="Blog 3" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
            </div>
            <div class="flex gap-2 mb-4">
                <span class="px-3 py-1 bg-card border border-border rounded-full text-xs text-white">Investment</span>
            </div>
            <h3 class="font-display text-xl font-semibold text-white mb-3 group-hover:text-primary transition">The Beginner's Guide to Commercial Real Estate</h3>
            <p class="text-muted text-sm leading-relaxed mb-6 flex-grow">Everything you need to know before making your first commercial property investment.</p>
            <div class="border-t border-border pt-4 mt-auto">
                <a href="#" class="text-white text-sm font-medium hover:text-primary transition inline-flex items-center gap-2">
                    Read Article <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>
        <?php endif; ?>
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
