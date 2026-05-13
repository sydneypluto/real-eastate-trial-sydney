<?php
$price    = get_post_meta( get_the_ID(), 'price', true );
$beds     = get_post_meta( get_the_ID(), 'bedrooms', true );
$baths    = get_post_meta( get_the_ID(), 'bathrooms', true );
$type     = get_post_meta( get_the_ID(), 'property_type', true );
?>

<article class="group bg-card border border-white/5 rounded-xl overflow-hidden hover:border-accent/40 transition flex flex-col h-full">
    <a href="<?php the_permalink(); ?>" class="block aspect-[16/10] overflow-hidden relative m-5 rounded-lg">
        <?php if ( has_post_thumbnail() ) : ?>
            <?php the_post_thumbnail( 'large', array(
                'class'   => 'w-full h-full object-cover group-hover:scale-105 transition duration-500',
                'loading' => 'lazy'
            ) ); ?>
        <?php else : ?>
            <!-- Fallback image when no Featured Image is set in WP Admin -->
            <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=800&q=80" alt="Placeholder Property Image" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
        <?php endif; ?>
    </a>

    <div class="p-6 pt-2 flex flex-col flex-grow">
        <h3 class="font-display text-xl font-semibold mb-2 group-hover:text-primary transition">
            <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
        </h3>

        <div class="text-muted text-sm leading-relaxed mb-6">
            <?php echo wp_trim_words( get_the_excerpt(), 12, '...' ); ?>
            <a href="<?php the_permalink(); ?>" class="text-white underline hover:text-primary transition">Read More</a>
        </div>

        <div class="flex flex-wrap gap-2 mb-8">
            <?php if ( $beds ) : ?>
            <div class="flex items-center gap-1.5 px-3 py-1.5 bg-bg rounded-full border border-border text-white text-xs">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 14h18M3 10h18M3 6h18M3 18h18"/></svg>
                <span><?php echo esc_html( $beds ); ?>-Bedroom</span>
            </div>
            <?php endif; ?>

            <?php if ( $baths ) : ?>
            <div class="flex items-center gap-1.5 px-3 py-1.5 bg-bg rounded-full border border-border text-white text-xs">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 22H15C20 22 22 20 22 15V9C22 4 20 2 15 2H9C4 2 2 4 2 9V15C2 20 4 22 9 22Z"/><path d="M7 10h10M7 14h10"/></svg>
                <span><?php echo esc_html( $baths ); ?>-Bathroom</span>
            </div>
            <?php endif; ?>

            <?php if ( $type ) : ?>
            <div class="flex items-center gap-1.5 px-3 py-1.5 bg-bg rounded-full border border-border text-white text-xs">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
                <span><?php echo esc_html( $type ); ?></span>
            </div>
            <?php endif; ?>
        </div>

        <div class="mt-auto flex items-center justify-between">
            <div>
                <p class="text-muted text-xs mb-1">Price</p>
                <?php if ( $price ) : ?>
                    <p class="font-display text-xl font-bold text-white"><?php echo esc_html( ret_format_price( $price ) ); ?></p>
                <?php endif; ?>
            </div>
            <a href="<?php the_permalink(); ?>" class="bg-primary hover:bg-primary-light text-white text-sm font-medium px-6 py-3 rounded-lg transition">
                View Property Details
            </a>
        </div>
    </div>
</article>
