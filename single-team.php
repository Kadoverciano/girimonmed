<?php get_header(); ?>

<main class="site-content">
    <div class="container">

        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>

        <article class="team-single">
            <h1 class="team-name"><?php the_title(); ?></h1>

            <?php if (has_post_thumbnail()) : ?>
            <div class="team-thumb"><?php the_post_thumbnail('large'); ?></div>
            <?php endif; ?>

            <div class="team-position"><?php the_excerpt(); ?></div>
            <div class="team-description"><?php the_content(); ?></div>

            <?php
                $categories = get_the_terms(get_the_ID(), 'team_category');
                if ($categories && !is_wp_error($categories)) : ?>
            <div class="team-categories">
                <?php foreach ($categories as $cat) : ?>
                <a href="<?php echo get_term_link($cat); ?>"><?php echo esc_html($cat->name); ?></a>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>

        </article>

        <?php endwhile; endif; ?>

    </div>
</main>

<?php get_footer(); ?>