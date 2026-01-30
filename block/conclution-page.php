<div class="conclution_page">
    <div class="container-content">
        <?php $title = get_sub_field( 'add-conclution-page' ); ?>

        <?php if ( $title ) : ?>
        <div class="h2-title conclution_page-title"><?php echo esc_html( $title ); ?></div>
        <?php endif; ?>

        <div class="conclution_page-inner">

            <?php 
            $chouse_page = get_sub_field( 'chouse-page' ); 
            ?>

            <?php if ( $chouse_page ) : ?>
            <?php foreach ( $chouse_page as $post ) : ?>
            <?php setup_postdata ( $post ); ?>

            <?php $img_src = get_the_post_thumbnail_url( get_the_ID(), 'large' ); ?>

            <div class="conclution_page-item">
                <a class="conclution_page-link" href="<?php the_permalink(); ?>">
                    <?php if ( $img_src ) : ?>
                    <img src="<?php echo esc_url( $img_src ); ?>" alt="<?php the_title_attribute(); ?>"
                        class="conclution_page-img">
                    <?php endif; ?>

                    <div class="conclution_page-fon"></div>
                    <div class="conclution_page-item_title"><?php the_title(); ?></div>
                </a>
            </div>

            <?php endforeach; ?>
            <?php wp_reset_postdata(); ?>
            <?php endif; ?>

        </div>
    </div>
</div>