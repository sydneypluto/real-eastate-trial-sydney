<?php get_header(); while ( have_posts() ) : the_post(); ?>

<article class="py-20 max-w-3xl mx-auto px-6">
    <h1 class="font-display text-4xl md:text-6xl font-bold mb-10"><?php the_title(); ?></h1>
    <div class="prose prose-invert prose-lg max-w-none text-muted leading-relaxed">
        <?php the_content(); ?>
    </div>
</article>

<?php endwhile; get_footer(); ?>
