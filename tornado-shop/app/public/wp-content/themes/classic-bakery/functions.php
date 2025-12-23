<?php
/**
 * Classic Bakery functions and definitions
 *
 * @package Classic Bakery
 */

/**
 * Set the content width based on the theme's design and stylesheet.
 */

if ( ! function_exists( 'classic_bakery_setup' ) ) :
/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which runs
 * before the init hook. The init hook is too late for some features, such as indicating
 * support post thumbnails.
 */
function classic_bakery_setup() {
	global $classic_bakery_content_width;
	if ( ! isset( $classic_bakery_content_width ) )
		$classic_bakery_content_width = 680;

	load_theme_textdomain( 'classic-bakery', get_template_directory() . '/languages' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'wp-block-styles');
	add_theme_support( 'align-wide' );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'custom-header', array(
		'default-text-color' => false,
		'header-text' => false,
	) );
	add_theme_support( 'custom-logo', array(
		'height'      => 100,
		'width'       => 100,
		'flex-height' => true,
	) );
	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'classic-bakery' ),
	) );
	add_theme_support( 'custom-background', array(
		'default-color' => 'ffffff'
	) );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
	) );
	/*
	 * Enable support for Post Formats.
	 */
	add_theme_support( 'post-formats', array('image','video','gallery','audio',) );
	
	add_editor_style( 'editor-style.css' );

	global $pagenow;

    if ( is_admin() && 'themes.php' === $pagenow && isset( $_GET['activated'] ) && current_user_can( 'manage_options' ) ) {
        add_action('admin_notices', 'classic_bakery_deprecated_hook_admin_notice');
    }
}
endif; // classic_bakery_setup
add_action( 'after_setup_theme', 'classic_bakery_setup' );

function classic_bakery_the_breadcrumb() {
    echo '<div class="breadcrumb my-3">';

    if (!is_home()) {
        echo '<a class="home-main align-self-center" href="' . esc_url(home_url()) . '">';
        bloginfo('name');
        echo "</a>";

        if (is_category() || is_single()) {
            the_category(' , ');
            if (is_single()) {
                echo '<span class="current-breadcrumb mx-3">' . esc_html(get_the_title()) . '</span>';
            }
        } elseif (is_page()) {
            echo '<span class="current-breadcrumb mx-3">' . esc_html(get_the_title()) . '</span>';
        }
    }

    echo '</div>';
}

function classic_bakery_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Blog Sidebar', 'classic-bakery' ),
		'description'   => __( 'Appears on blog page sidebar', 'classic-bakery' ),
		'id'            => 'sidebar-1',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => __( 'Page Sidebar', 'classic-bakery' ),
		'id'            => 'sidebar-2',
		'description'   => __( 'Add widgets here to appear in your sidebar on pages.', 'classic-bakery' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => __( 'Sidebar 3', 'classic-bakery' ),
		'id'            => 'sidebar-3',
		'description'   => __( 'Add widgets here to appear in your sidebar on blog posts and archive pages.', 'classic-bakery' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );

	register_sidebar( array(
		'name'          => __( 'Shop Page Sidebar', 'classic-bakery' ),
		'description'   => __( 'Appears on shop page', 'classic-bakery' ),
		'id'            => 'woocommerce_sidebar',
		'before_widget' => '<aside id="%1$s" class="widget %2$s">',
		'after_widget'  => '</aside>',
		'before_title'  => '<h3 class="widget-title">',
		'after_title'   => '</h3>',
	) );
	register_sidebar(array(
        'name'          => __('Single Product Sidebar', 'classic-bakery'),
        'description'   => __('Sidebar for single product pages', 'classic-bakery'),
		'id'            => 'woocommerce-single-sidebar',
        'before_widget' => '<aside id="%1$s" class="widget %2$s">',
        'after_widget'  => '</aside>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));	
}
add_action( 'widgets_init', 'classic_bakery_widgets_init' );

// Change number of products per row to 4
add_filter('loop_shop_columns', 'classic_bakery_loop_columns');
if (!function_exists('classic_bakery_loop_columns')) {
    function classic_bakery_loop_columns() {
        $colm = get_theme_mod('classic_bakery_products_per_row', 4); // Default to 4 if not set
        return $colm;
    }
}

// Use the customizer setting to set the number of products per page
function classic_bakery_products_per_page($cols) {
    $cols = get_theme_mod('classic_bakery_products_per_page', 9); // Default to 9 if not set
    return $cols;
}
add_filter('loop_shop_per_page', 'classic_bakery_products_per_page', 9);

function classic_bakery_scripts() {
	wp_enqueue_style( 'bootstrap-css', esc_url(get_template_directory_uri())."/css/bootstrap.css" );
	wp_enqueue_style( 'owl.carousel-css', esc_url(get_template_directory_uri())."/css/owl.carousel.css" );
	wp_enqueue_style( 'classic-bakery-basic-style', get_stylesheet_uri() );
	wp_style_add_data('classic-bakery-basic-style', 'rtl', 'replace');
	wp_enqueue_style( 'classic-bakery-responsive', esc_url(get_template_directory_uri())."/css/responsive.css" );
	wp_enqueue_style( 'classic-bakery-default', esc_url(get_template_directory_uri())."/css/default.css" );
	wp_enqueue_script( 'owl.carousel-js', esc_url(get_template_directory_uri()). '/js/owl.carousel.js', array('jquery') );
	wp_enqueue_script( 'bootstrap-js', esc_url(get_template_directory_uri()). '/js/bootstrap.js', array('jquery') );
	wp_enqueue_script( 'classic-bakery-theme', esc_url(get_template_directory_uri()) . '/js/theme.js' );
	
	wp_enqueue_style( 'font-awesome-css', esc_url(get_template_directory_uri())."/css/fontawesome-all.css" );
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	require_once get_theme_file_path( 'inc/wptt-webfont-loader.php' );

	require get_parent_theme_file_path( '/inc/color-scheme/custom-color-control.php' );
	wp_add_inline_style( 'classic-bakery-basic-style',$classic_bakery_color_scheme_css );
	wp_add_inline_style( 'classic-bakery-default',$classic_bakery_color_scheme_css );

	// font-family
	$classic_bakery_headings_font = esc_html(get_theme_mod('classic_bakery_headings_fonts'));
	$classic_bakery_body_font = esc_html(get_theme_mod('classic_bakery_body_fonts'));

	if ($classic_bakery_headings_font) {
	    wp_enqueue_style('classic-bakery-headings-fonts', 'https://fonts.googleapis.com/css?family=' . $classic_bakery_headings_font);
	} else {
	    wp_enqueue_style('emilys+candy', 'https://fonts.googleapis.com/css?family=Emilys+Candy');
	}

	if ($classic_bakery_body_font) {
	    wp_enqueue_style('poppins', 'https://fonts.googleapis.com/css?family=' . $classic_bakery_body_font);
	} else {
	    wp_enqueue_style('classic-bakery-source-body', 'https://fonts.googleapis.com/css?family=Poppins:0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900');
	}

}
add_action( 'wp_enqueue_scripts', 'classic_bakery_scripts' );

function classic_bakery_setup_theme() {
	// Footer Link
	define('CLASSIC_BAKERY_FOOTER_LINK',__('https://www.theclassictemplates.com/products/free-bakery-wordpress-theme','classic-bakery'));

	if ( ! defined( 'CLASSIC_BAKERY_PRO_NAME' ) ) {
		define('CLASSIC_BAKERY_PRO_NAME',__('About Classic Bakery','classic-bakery'));
	}	
	if ( ! defined( 'CLASSIC_BAKERY_THEME_PAGE' ) ) {
	define('CLASSIC_BAKERY_THEME_PAGE',__('https://www.theclassictemplates.com/collections/best-wordpress-templates','classic-bakery'));
	}
	if ( ! defined( 'CLASSIC_BAKERY_SUPPORT' ) ) {
	define('CLASSIC_BAKERY_SUPPORT',__('https://wordpress.org/support/theme/classic-bakery','classic-bakery'));
	}
	if ( ! defined( 'CLASSIC_BAKERY_REVIEW' ) ) {
	define('CLASSIC_BAKERY_REVIEW',__('https://wordpress.org/support/theme/classic-bakery/reviews/','classic-bakery'));
	}
	if ( ! defined( 'CLASSIC_BAKERY_PRO_DEMO' ) ) {
	define('CLASSIC_BAKERY_PRO_DEMO',__('https://live.theclassictemplates.com/demo/classic-bakery','classic-bakery'));
	}
	if ( ! defined( 'CLASSIC_BAKERY_PREMIUM_PAGE' ) ) {
	define('CLASSIC_BAKERY_PREMIUM_PAGE',__('https://www.theclassictemplates.com/products/bakery-wordpress-theme','classic-bakery'));
	}
	if ( ! defined( 'CLASSIC_BAKERY_THEME_DOCUMENTATION' ) ) {
	define('CLASSIC_BAKERY_THEME_DOCUMENTATION',__('https://live.theclassictemplates.com/demo/docs/classic-bakery-free/','classic-bakery'));
	}
	if ( ! defined( 'CLASSIC_BAKERY_BUNDLE_PAGE' ) ) {
		define('CLASSIC_BAKERY_BUNDLE_PAGE',__('https://www.theclassictemplates.com/products/wordpress-theme-bundle','classic-bakery'));
	}
}
add_action( 'after_setup_theme', 'classic_bakery_setup_theme' );

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/upgrade-to-pro.php';

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
require get_template_directory() . '/inc/jetpack.php';

/**
 * Load TGM.
 */
require get_template_directory() . '/inc/tgm/tgm.php';

/**
 * Theme Info Page.
 */
require get_template_directory() . '/inc/addon.php';

/**
 * Google Fonts
 */
require get_template_directory() . '/inc/gfonts.php';

// select
require get_template_directory() . '/inc/select/category-dropdown-custom-control.php';
	
/* Starter Content */
	add_theme_support( 'starter-content', array(
		'widgets' => array(
			'footer-1' => array(
				'categories',
			),
			'footer-2' => array(
				'archives',
			),
			'footer-3' => array(
				'meta',
			),
			'footer-4' => array(
				'search',
			),
		),
    ));

// logo
if ( ! function_exists( 'classic_bakery_the_custom_logo' ) ) :
/**
 * Displays the optional custom logo.
 *
 * Does nothing if the custom logo is not available.
 *
 */
function classic_bakery_the_custom_logo() {
	if ( function_exists( 'the_custom_logo' ) ) {
		the_custom_logo();
	}
}
endif;

if ( ! function_exists( 'classic_bakery_sanitize_integer' ) ) {
	function classic_bakery_sanitize_integer( $input ) {
		return (int) $input;
	}
}

/*radio button sanitization*/
function classic_bakery_sanitize_choices( $input, $setting ) {
    global $wp_customize;
    $control = $wp_customize->get_control( $setting->id );
    if ( array_key_exists( $input, $control->choices ) ) {
        return $input;
    } else {
        return $setting->default;
    }
}

add_filter( 'woocommerce_enable_setup_wizard', '__return_false' );

/* Activation Notice */
function classic_bakery_deprecated_hook_admin_notice() {
    $classic_bakery_theme = wp_get_theme();
    $classic_bakery_dismissed = get_user_meta( get_current_user_id(), 'classic_bakery_dismissable_notice', true );
    if ( !$classic_bakery_dismissed) { ?>
        <div class="getstrat updated notice notice-success is-dismissible notice-get-started-class">
            <div class="admin-image">
                <img style="width: 100%;max-width: 320px;line-height: 40px;display: inline-block;vertical-align: top;border: 2px solid #ddd;border-radius: 4px;" src="<?php echo esc_url(get_stylesheet_directory_uri()) .'/screenshot.png'; ?>" />
            </div>
            <div class="admin-content" >
                <h1><?php 
				/* translators: 1: Theme name, 2: Theme version. */
				printf( esc_html__( 'Welcome to %1$s %2$s', 'classic-bakery' ), esc_html($classic_bakery_theme->get( 'Name' )), esc_html($classic_bakery_theme->get( 'Version' ))); ?>
                </h1>
                <p><?php _e('Get Started With Theme By Clicking On Getting Started.', 'classic-bakery'); ?></p>
                <div style="display: grid;">
                    <a class="admin-notice-btn button button-hero upgrade-pro" target="_blank" href="<?php echo esc_url( CLASSIC_BAKERY_PREMIUM_PAGE ); ?>"><?php esc_html_e('Upgrade Pro', 'classic-bakery') ?><i class="dashicons dashicons-cart"></i></a>
                    <a class="admin-notice-btn button button-hero" href="<?php echo esc_url( admin_url( 'themes.php?page=classic-bakery' )); ?>"><?php esc_html_e( 'Get started', 'classic-bakery' ) ?><i class="dashicons dashicons-backup"></i></a>
                    <a class="admin-notice-btn button button-hero" target="_blank" href="<?php echo esc_url( CLASSIC_BAKERY_THEME_DOCUMENTATION ); ?>"><?php esc_html_e('Free Doc', 'classic-bakery') ?><i class="dashicons dashicons-visibility"></i></a>
                    <a  class="admin-notice-btn button button-hero" target="_blank" href="<?php echo esc_url( CLASSIC_BAKERY_PRO_DEMO ); ?>"><?php esc_html_e('View Demo', 'classic-bakery') ?><i class="dashicons dashicons-awards"></i></a>
                </div>
            </div>
        </div>
    <?php }
}