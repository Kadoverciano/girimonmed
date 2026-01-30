<div class="ourteam_block">
    <div class="container-content">
        <h2 class="h2-title ourteam_block-title"><?php the_sub_field( 'title-doctors' ); ?></h2>
        <div class="ourteam_block-inner">
            <?php $add_doctors = get_sub_field( 'add-doctors' ); ?>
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
                <div class="ourteam_block-row">
                    <div class="ourteam_block-col">
                        <?php if($img_url): ?>
                        <img src="<?php echo esc_url($img_url); ?>" alt="<?php the_title_attribute(); ?>"
                            class="ourteam_block-foto">
                        <?php endif; ?>
                    </div>
                    <div class="ourteam_block-col">
                        <div class="ourteam_block-group">
                            <div class="ourteam_block-ob">
                                <div class="ourteam_block-item_title"><?php the_title(); ?></div>
                                <div class="ourteam_block-spec">
                                    <?php the_excerpt(); ?>
                                </div>
                            </div>

                            <?php if ( $is_special ) : ?>
                            <a href="https://wa.me/995557533692" class="btn-whatsapp ourteam_block-btn" target="_blank"
                                rel="nofollow">Call Now</a>
                            <?php else : ?>
                            <button class="btn ourteam_block-btn js-open-modal"
                                data-modal-id="modal-<?php echo $current_id; ?>">View More</button>

                            <div id="modal-<?php echo $current_id; ?>" class="team-modal-overlay">
                                <div class="team-modal-content">
                                    <button class="team-modal-close">&times;</button>
                                    <div class="team-modal-body">
                                        <?php if($img_url): ?>
                                        <img src="<?php echo esc_url($img_url); ?>"
                                            alt="<?php the_title_attribute(); ?>" class="modal-img">
                                        <?php endif; ?>
                                        <h3><?php the_title(); ?></h3>
                                        <div class="modal-text">
                                            <?php the_content(); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endif; ?>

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