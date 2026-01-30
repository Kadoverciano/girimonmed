<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <div class="splash">
        <video class="splash-video" autoplay muted loop playsinline
            poster="/wp-content/uploads/2026/01/Gemini_Generated_Image_ert24cert24cert2.jpg">
            <source src="/wp-content/uploads/2026/01/File.webm" type="video/webm">
            <source src="/wp-content/uploads/2026/01/File.mp4" type="video/mp4">
        </video>
        <div class="splash-fon"></div>
        <div class="container">
            <div class="splash-container">
                <div class="splash-content">
                    <h1 class="splash-title">Welcome to GI Rimon!</h1>
                    <div class="splash-subtitle">Please choose your language and service category</div>
                    <div class="splash-lang">
                        <?php get_template_part( 'template-parts/lang-switcher' ); ?>
                    </div>
                    <div class="splash-text">This translation was generated automatically and may contain minor
                        inaccuracies.</div>
                </div>
                <div class="splash-inner">
                    <a href="/directors" class="splash-item">
                        <img src="/wp-content/uploads/2026/01/GI-Rimon.png" alt="GI-Rimon" class="splash-item_img">
                    </a>
                    <a href="/fertility" class="splash-item">
                        <img src="/wp-content/uploads/2026/01/GI-Rimon2.png" alt="GI-Rimon Firtility"
                            class="splash-item_img">
                    </a>
                    <a href="/med" class="splash-item">
                        <img src="/wp-content/uploads/2026/01/GI-Rimon3.png" alt="GI-Rimon MED" class="splash-item_img">
                    </a>
                    <a href="/beauty" class="splash-item">
                        <img src="/wp-content/uploads/2026/01/GI-Rimon4.png" alt="GI-Rimon Beauty"
                            class="splash-item_img">
                    </a>
                    <a href="#" class="splash-item">
                        <img src="/wp-content/uploads/2026/01/GI-Rimon5.png" alt="GI-Rimon Armenia"
                            class="splash-item_img">
                        <span>COMMING SOON</span>
                    </a>
                    <a href="/legislation" class="splash-item">
                        <img src="/wp-content/uploads/2026/01/GI-Rimon6.png" alt="GI-Rimon Legislation"
                            class="splash-item_img">
                    </a>
                </div>
            </div>
        </div>

    </div>
    <?php get_template_part('/template-parts/lang-switcher'); ?>
    <?php wp_footer(); ?>
</body>

</html>