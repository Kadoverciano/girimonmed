<?php get_header(); ?>

<div class="content_page">

    <?php if ( $blank_show_header ) : ?>
    <div class="site-title">
        <div class="site-title-bg">
            <h1><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a>
            </h1>
            <?php if ( $blank_description || is_customize_preview() ) : ?>
            <p class="site-description"><?php echo esc_html( $blank_description ); ?></p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php get_footer(); ?>