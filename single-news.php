<?php get_header(); ?>

<main class="site-content">
    <div class="container">

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <article class="news-single">
            <h1 class="news-title"><?php the_title(); ?></h1>
            <div class="news-date"><?php echo get_the_date(); ?></div>

            <?php if (has_post_thumbnail()) : ?>
            <div class="news-thumb"><?php the_post_thumbnail('large'); ?></div>
            <?php endif; ?>

            <div class="news-content"><?php the_content(); ?></div>

        </article>

        <?php endwhile; endif; ?>

    </div>
</main>

<?php get_footer(); ?>