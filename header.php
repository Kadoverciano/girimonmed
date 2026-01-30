<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Spectral+SC:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;1,200;1,300;1,400;1,500;1,600;1,700;1,800&display=swap"
        rel="stylesheet">

</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div class="wrapper">
        <header class="header">
            <div class="container">
                <div class="header-inner">

                    <div class="header-logo">
                        <?php
                    if ( function_exists( 'the_custom_logo' ) ) {
                        the_custom_logo();
                    }
                ?>
                    </div>

                    <button class="burger-menu" aria-label="Открыть меню">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>

                    <div class="header-menu-wrapper" id="mobile-menu-overlay">

                        <button class="close-menu" aria-label="Закрыть меню">&times;</button>

                        <div class="mobile-header-top">
                            <?php get_template_part( 'template-parts/lang-switcher' ); ?>
                        </div>

                        <nav class="header-nav">
                            <?php
                        wp_nav_menu([
                            'theme_location' => 'header-menu',
                            'menu_class'     => 'main-menu', 
                            'container'      => false,
                        ]);
                    ?>
                        </nav>
                    </div>

                </div>
            </div>
            <div class="splash-lang_fix">
                <?php get_template_part( 'template-parts/lang-switcher' ); ?>
            </div>
        </header>
        <div class="body-overlay"></div>

        <!-- Начало контента -->
        <main class="main">