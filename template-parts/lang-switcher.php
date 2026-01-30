<?php


if ( function_exists( 'pll_the_languages' ) ) {
    $languages = pll_the_languages( array( 'raw' => 1 ) );
    $current_lang_slug = pll_current_language();
    
    if ( isset( $languages[$current_lang_slug] ) ) {
        $current_lang_data = $languages[$current_lang_slug];
        unset($languages[$current_lang_slug]);
        ?>

<div class="lang-switcher" id="langSwitcher">

    <div class="lang-current">
        <img src="<?php echo esc_url( $current_lang_data['flag'] ); ?>"
            alt="<?php echo esc_attr( $current_lang_data['name'] ); ?>">
        <svg class="lang-arrow" width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1 1L5 5L9 1" stroke="#333333" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </div>

    <div class="lang-dropdown">
        <?php foreach ( $languages as $lang ) : ?>
        <a href="<?php echo esc_url( $lang['url'] ); ?>" class="lang-item">
            <img src="<?php echo esc_url( $lang['flag'] ); ?>" alt="<?php echo esc_attr( $lang['name'] ); ?>">
        </a>
        <?php endforeach; ?>
    </div>

</div>

<?php 
    }
} 
?>