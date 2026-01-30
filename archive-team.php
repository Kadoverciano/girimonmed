<?php get_header(); ?>

<main class="site-content">
    <div class="container">

        <h1>Наша команда</h1>

        <?php if (have_posts()) : ?>
        <div class="team-list">
            <?php while (have_posts()) : the_post(); ?>
            <article class="team-member">
                <a href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                    <div class="team-thumb"><?php the_post_thumbnail('medium'); ?></div>
                    <?php endif; ?>
                    <h2 class="team-name"><?php the_title(); ?></h2>
                </a>
                <div class="team-position"><?php the_excerpt(); ?></div>
            </article>
            <?php endwhile; ?>
        </div>

        <div class="pagination">
            <?php echo paginate_links(); ?>
        </div>

        <?php else : ?>
        <p>Членов команды пока нет.</p>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>