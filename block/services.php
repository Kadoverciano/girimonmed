<div class="services_block">
    <div class="container-content">
        <h2 class="h2-title services_block-title"><?php the_sub_field( 'title-services' ); ?></h2>
        <div class="services_block-inner">
            <?php $conclution_services = get_sub_field( 'conclution-services' ); ?>
            <?php if ( $conclution_services ) : ?>
            <?php foreach ( $conclution_services as $post ) : ?>
            <?php setup_postdata ( $post ); ?>
            <div class="services_block-item">
                <div class="services_block-group">
                    <img src="/wp-content/uploads/2026/01/cropped-logo.avif" alt="Logo" class="services_block-icon">
                    <div class="services_block-item_title"><?php the_title(); ?></div>
                </div>
                <div class="services_block-text"><?php the_excerpt(); ?></div>
                <div class="services_block-button">
                    <a class="btn services_block-btn" href="<?php the_permalink(); ?>">View</a>
                </div>
            </div>

            <?php endforeach; ?>
            <?php wp_reset_postdata(); ?>
            <?php endif; ?>

        </div>
        <div class="services_block-bottom">
            <a class="btn services_block-full" href="/services">More Services</a>
        </div>
    </div>
</div>