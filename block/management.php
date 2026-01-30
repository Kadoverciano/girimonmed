<div class="ourteam_block">
    <div class="container-content">
        <?php 
        $title = get_sub_field('title-management');

        if ( ! empty($title) ) : ?>
        <h2 class="h2-title ourteam_block-title"><?php echo esc_html($title); ?></h2>
        <?php endif; ?>


        <div class="ourteam_block-inner">
            <?php $add_doctors = get_sub_field( 'add-management' ); ?>
            <?php if ( $add_doctors ) : ?>
            <?php foreach ( $add_doctors as $post ) : ?>
            <?php setup_postdata ( $post ); ?>

            <?php 
                        $current_id = get_the_ID();
                        $img_url = get_the_post_thumbnail_url( $current_id, 'large' );
                        $is_special = ( $current_id == 124 );
                        $item_classes = 'ourteam_block-item';
                        if ( $is_special ) {
                            $item_classes .= ' border-green';
                        }
                    ?>

            <div class="<?php echo esc_attr($item_classes); ?>">
                <div class="nourteam_block-row">
                    <div class="nourteam_block-col">
                        <?php if($img_url): ?>
                        <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title_attribute(); ?>"
                            class="nourteam_block-foto">
                        <?php endif; ?>
                        <div class="nourteam_block-spec">
                            <?php the_excerpt(); ?>
                        </div>
                        <div class="nourteam_block-group">
                            <a href="<?php the_field( 'link-phone' ); ?>"
                                class="btn-whatsapp nourteam_block-btn_whatsapp" target="_blank" rel="nofollow">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="24" height="24">
                                    <path fill="#ffffff"
                                        d="M20.01 15.38c-1.23 0-2.42-.2-3.53-.56a.977.977 0 0 0-1.01.24l-1.51 1.51a15.09 15.09 0 0 1-6.59-6.59l1.51-1.51a.977.977 0 0 0 .24-1.01C8.79 6.3 8.6 5.11 8.6 3.88c0-.99-1-1.88-1.98-1.88H4.21a1 1 0 0 0-1 1c0 8.84 7.16 16 16 16a1 1 0 0 0 1-1v-3.41c0-.99-1-1.88-1.98-1.88z" />
                                </svg><span>Call</span></a>
                            <button class="btn nourteam_block-btn js-open-modal"
                                data-modal-id="modal-<?php echo $current_id; ?>"><?php the_title(); ?></button>

                        </div>
                    </div>



                    <div id="modal-<?php echo $current_id; ?>" class="team-modal-overlay">
                        <div class="team-modal-content">
                            <button class="team-modal-close">&times;</button>
                            <div class="team-modal-body">
                                <?php if($img_url): ?>
                                <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title_attribute(); ?>"
                                    class="modal-img">
                                <?php endif; ?>
                                <h3><?php the_title(); ?></h3>
                                <div class="modal-text">
                                    <?php the_content(); ?>
                                </div>
                            </div>
                        </div>
                    </div>



                </div>
            </div>

            <?php endforeach; ?>
            <?php wp_reset_postdata(); ?>
            <?php endif; ?>

        </div>
    </div>
</div>