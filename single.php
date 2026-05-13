<?php get_header(); while ( have_posts() ) : the_post(); ?>

<article class="py-16 max-w-3xl mx-auto px-6">
    <p class="text-accent text-sm uppercase tracking-wider mb-4"><?php echo get_the_date(); ?></p>
    <h1 class="font-display text-4xl md:text-6xl font-bold mb-6 leading-tight"><?php the_title(); ?></h1>

    <?php if ( has_post_thumbnail() ) : ?>
        <div class="aspect-video bg-card overflow-hidden mb-10">
            <?php the_post_thumbnail( 'large', array( 'class' => 'w-full h-full object-cover' ) ); ?>
        </div>
    <?php endif; ?>

    <div class="prose prose-invert prose-lg max-w-none text-muted leading-relaxed">
        <?php the_content(); ?>
    </div>
</article>

<?php endwhile; get_footer(); ?>
