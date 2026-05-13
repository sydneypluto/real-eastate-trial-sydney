<?php get_header(); ?>

<section class="border-b border-white/10 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <p class="text-accent text-sm uppercase tracking-[0.3em] mb-4">Journal</p>
        <h1 class="font-display text-5xl md:text-6xl font-bold">
            <?php echo is_home() ? 'Blog' : esc_html( get_the_archive_title() ); ?>
        </h1>
    </div>
</section>

<section class="py-16 max-w-7xl mx-auto px-6">
    <?php if ( have_posts() ) : ?>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php while ( have_posts() ) : the_post(); ?>
                <article class="group">
                    <a href="<?php the_permalink(); ?>" class="block aspect-video bg-card overflow-hidden mb-4">
                        <?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition duration-500' ) ); endif; ?>
                    </a>
                    <p class="text-accent text-xs uppercase tracking-wider mb-2"><?php echo get_the_date(); ?></p>
                    <h2 class="font-display text-xl font-semibold mb-3 group-hover:text-accent transition">
                        <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                    </h2>
                    <p class="text-muted text-sm leading-relaxed"><?php the_excerpt(); ?></p>
                </article>
            <?php endwhile; ?>
        </div>

        <div class="mt-16 flex justify-center">
            <?php the_posts_pagination( array( 'prev_text' => '← Previous', 'next_text' => 'Next →' ) ); ?>
        </div>
    <?php else : ?>
        <p class="text-muted text-center py-16">No posts yet.</p>
    <?php endif; ?>
</section>

<?php get_footer(); ?>
