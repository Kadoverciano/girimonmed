<?php
/**
 * Intentionally Blank Theme functions
 *
 * @package WordPress
 * @subpackage girimonmed
 */

if ( ! function_exists( 'blank_setup' ) ) :
	/**
	 * Sets up theme defaults and registers the various WordPress features that
	 * this theme supports.
	 */
	function blank_setup() {
		load_theme_textdomain( 'girimonmed' );
		add_theme_support( 'automatic-feed-links' );
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support('html5', ['search-form', 'gallery', 'caption']);

		// This theme allows users to set a custom background.
		add_theme_support(
			'custom-background',
			array(
				'default-color' => 'f5f5f5',
			)
		);

		add_theme_support(
			'custom-logo',
			array(
				'height'      => 512,
				'width'       => 512,
				'flex-height' => true,
				'flex-width'  => true,
				'header-text' => array( 'site-title', 'site-description' ),
				'unlink-homepage-logo' => true,
			)
		);
	}
endif; // end function_exists blank_setup.

add_action( 'after_setup_theme', 'blank_setup' );

remove_action( 'wp_head', '_custom_logo_header_styles' );

remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );

if ( ! is_admin() ) {

	// we have only one page, no need for speculative load rules
	add_filter( 'wp_speculation_rules_configuration', '__return_null' );
	
	// removes fix for lazy loaded images
	add_filter('wp_img_tag_add_auto_sizes', '__return_false');

	// No need for global styles in a classic theme
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles' );
	remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );

	add_action(
		'wp_enqueue_scripts',
		function() {
			wp_dequeue_style( 'classic-theme-styles' );
			wp_dequeue_style( 'wp-block-library' );
		}
	, 100 );
}
/**
 * Sets up theme defaults and registers the various WordPress features that
 * this theme supports.

 * @param class $wp_customize Customizer object.
 */
function blank_customize_register( $wp_customize ) {
	$wp_customize->remove_section( 'static_front_page' );

	$wp_customize->add_section(
		'blank_footer',
		array(
			'title'      => __( 'Footer', 'girimonmed' ),
			'priority'   => 120,
			'capability' => 'edit_theme_options',
			'panel'      => '',
		)
	);
	$wp_customize->add_setting(
		'blank_copyright',
		array(
			'type'              => 'theme_mod',
			'default'           => __( 'Intentionally Blank - Proudly powered by WordPress', 'girimonmed' ),
			'sanitize_callback' => 'wp_kses_post',
		)
	);

	/**
	 * Checkbox sanitization function

	 * @param bool $checked Whether the checkbox is checked.
	 * @return bool Whether the checkbox is checked.
	 */
	function blank_sanitize_checkbox( $checked ) {
		// Returns true if checkbox is checked.
		return ( ( isset( $checked ) && true === $checked ) ? true : false );
	}
	$wp_customize->add_setting(
		'blank_show_copyright',
		array(
			'default'           => true,
			'sanitize_callback' => 'blank_sanitize_checkbox',
		)
	);
	$wp_customize->add_control(
		'blank_copyright',
		array(
			'type'     => 'textarea',
			'label'    => __( 'Copyright Text', 'girimonmed' ),
			'section'  => 'blank_footer',
			'settings' => 'blank_copyright',
			'priority' => '10',
		)
	);
	$wp_customize->add_control(
		'blank_footer_copyright_hide',
		array(
			'type'     => 'checkbox',
			'label'    => __( 'Show footer with copyright Text', 'girimonmed' ),
			'section'  => 'blank_footer',
			'settings' => 'blank_show_copyright',
			'priority' => '20',
		)
	);
}
add_action( 'customize_register', 'blank_customize_register', 100 );


// ============================
// 1. Регистрация меню
// ============================
function mytheme_register_menus() {
    register_nav_menus([
        'header-menu' => __('Header Menu', 'mytheme'),
        'footer-menu' => __('Footer Menu', 'mytheme'),
    ]);
}
add_action('after_setup_theme', 'mytheme_register_menus');



// ============================
// 2. Подключение CSS и JS
// ============================
function mytheme_enqueue_assets() {

    // CSS
    wp_enqueue_style(
        'mytheme-reset', 
        get_template_directory_uri() . '/assets/css/reset.css', 
        [], 
        filemtime(get_template_directory() . '/assets/css/reset.css')
    );

    wp_enqueue_style(
        'mytheme-style', 
        get_template_directory_uri() . '/assets/css/style.css', 
        ['mytheme-reset'], 
        filemtime(get_template_directory() . '/assets/css/style.css')
    );

    wp_enqueue_style(
        'mytheme-mobile', 
        get_template_directory_uri() . '/assets/css/mobile.css', 
        ['mytheme-style'], 
        filemtime(get_template_directory() . '/assets/css/mobile.css')
    );

    // JS
    wp_enqueue_script(
        'mytheme-app', 
        get_template_directory_uri() . '/assets/js/app.js', 
        [], 
        filemtime(get_template_directory() . '/assets/js/app.js'), 
        true 
    );
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_assets');


// Подключение файла с CPT
require_once get_template_directory() . '/inc/post-type/custom-post-type.php';

// Шорткод для iframe
function mytheme_iframe_shortcode( $atts ) {
    $atts = shortcode_atts(
        array(
            'src'    => '',
            'width'  => '100%',
            'height' => '500',
        ), 
        $atts
    );

    if ( empty( $atts['src'] ) ) {
        return '';
    }

    return '<iframe src="' . esc_url( $atts['src'] ) . '" width="' . esc_attr( $atts['width'] ) . '" height="' . esc_attr( $atts['height'] ) . '" frameborder="0" allowfullscreen></iframe>';
}
add_shortcode( 'my_iframe', 'mytheme_iframe_shortcode' );


// Удаляем category для CPT

function mytheme_remove_tax_slug( $args, $taxonomy ) {
    $target_taxonomies = [
        'news_category', 
        'team_category', 
        'service_category', 
        'gallery_category'
    ];

    // Если текущая таксономия в списке
    if ( in_array( $taxonomy, $target_taxonomies ) ) {
        $args['rewrite']['slug'] = '/';
        $args['rewrite']['with_front'] = false;
    }

    return $args;
}
add_filter( 'register_taxonomy_args', 'mytheme_remove_tax_slug', 10, 2 );

function mytheme_detect_tax_rewrite_rules( $wp_rewrite ) {
    $taxonomies = get_taxonomies( [ 'public' => true, '_builtin' => false ], 'objects' );
    
    $target_taxonomies = [
        'news_category', 
        'team_category', 
        'service_category', 
        'gallery_category'
    ];

    foreach ( $taxonomies as $taxonomy ) {
        if ( in_array( $taxonomy->name, $target_taxonomies ) ) {
            $categories = get_terms( [ 'taxonomy' => $taxonomy->name, 'hide_empty' => false ] );
            
            if( !empty($categories) && !is_wp_error($categories) ){
                foreach ( $categories as $category ) {
                    add_rewrite_rule(
                        '^' . $category->slug . '/?$',
                        'index.php?' . $taxonomy->name . '=' . $category->slug,
                        'top'
                    );
                    add_rewrite_rule(
                        '^' . $category->slug . '/page/([0-9]{1,})/?$',
                        'index.php?' . $taxonomy->name . '=' . $category->slug . '&paged=$matches[1]',
                        'top'
                    );
                }
            }
        }
    }
}
add_action( 'init', 'mytheme_flush_rewrite_rules_maybe', 99 );

function mytheme_flush_rewrite_rules_maybe() {
    add_action('generate_rewrite_rules', 'mytheme_detect_tax_rewrite_rules');
    
}