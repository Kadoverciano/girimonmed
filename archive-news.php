<?php get_header(); ?>

<main class="site-content">
    <div class="container">

        <h1>Новости</h1>

        <?php if (have_posts()) : ?>
        <div class="news-list">
            <?php while (have_posts()) : the_post(); ?>
            <article class="news-item">
                <a href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                    <div class="news-thumb"><?php the_post_thumbnail('medium'); ?></div>
                    <?php endif; ?>
                    <h2 class="news-title"><?php the_title(); ?></h2>
                </a>
                <div class="news-excerpt"><?php the_excerpt(); ?></div>
                <div class="news-date"><?php echo get_the_date(); ?></div>
            </article>
            <?php endwhile; ?>
        </div>

        <!-- Пагинация -->
        <div class="pagination">
            <?php
                echo paginate_links([
                    'prev_text' => __('« Previous'),
                    'next_text' => __('Next »'),
                ]);
                ?>
        </div>

        <?php else : ?>
        <p>Новостей пока нет.</p>
        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>