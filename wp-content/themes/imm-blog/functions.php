<?php
/**
 * IMM blog functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package IMM_blog
 */

if ( ! defined( '_S_VERSION' ) ) {
	// Replace the version number of the theme on each release.
	define( '_S_VERSION', '1.0.0' );
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function imm_blog_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on IMM blog, use a find and replace
		* to change 'imm-blog' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'imm-blog', get_template_directory() . '/languages' );

	// Add default posts and comments RSS feed links to head.
	add_theme_support( 'automatic-feed-links' );

	/*
		* Let WordPress manage the document title.
		* By adding theme support, we declare that this theme does not use a
		* hard-coded <title> tag in the document head, and expect WordPress to
		* provide it for us.
		*/
	add_theme_support( 'title-tag' );

	/*
		* Enable support for Post Thumbnails on posts and pages.
		*
		* @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		*/
	add_theme_support( 'post-thumbnails' );

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'main-menu' => __('Main Menu', 'immblog'),
            'community' => __('Community', 'immblog'),
            'academics' => __('Academics', 'immblog')
		)
	);

	/*
		* Switch default core markup for search form, comment form, and comments
		* to output valid HTML5.
		*/
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'imm_blog_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support( 'customize-selective-refresh-widgets' );

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 250,
			'width'       => 250,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);
}
add_action( 'after_setup_theme', 'imm_blog_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function imm_blog_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'imm_blog_content_width', 640 );
}
add_action( 'after_setup_theme', 'imm_blog_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function imm_blog_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Footer', 'imm-blog' ),
			'id'            => 'footer-1',
			'description'   => esc_html__( 'Add widgets here.', 'imm-blog' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h4 class="mb-3 pb-1 gt-sectra">',
			'after_title'   => '</h4>',
		)
	);
}
add_action( 'widgets_init', 'imm_blog_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function imm_blog_scripts() {
	wp_enqueue_style( 'imm-blog-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'imm-blog-style', 'rtl', 'replace' );

	wp_enqueue_script( 'imm-blog-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'imm_blog_scripts' );


/*
    =============================================
        THEME STYLES
    =============================================
*/

function immindia_content_theme_scripts(){
  // theme styles
  wp_enqueue_style( 'stylesheet', get_stylesheet_uri() );
  wp_enqueue_style( 'owlstyle', get_template_directory_uri().'/asset/css/owl.style.css' );
  wp_enqueue_style( 'owlcss', get_template_directory_uri().'/asset/css/owl.carousel.css' );
  wp_enqueue_style( 'bootstrapcss', 'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css' );
  wp_enqueue_style( 'theme-style', get_template_directory_uri().'/style.css');
  wp_enqueue_style( 'event', get_template_directory_uri().'/asset/css/css-event.css');
  wp_enqueue_style( 'stylecss', get_template_directory_uri().'/asset/css/style-1.css');
  wp_enqueue_style( 'fonts', 'https://fonts.gstatic.com');
  wp_enqueue_style( 'all', 'https://pro.fontawesome.com/releases/v5.10.0/css/all.css');
  //theme scripts
  wp_enqueue_script( 'bootstrap', 'https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js', array(), '', true);
  wp_enqueue_script( 'jquery', 'https://code.jquery.com/jquery-3.2.1.min.js', array(), '', true);
  wp_enqueue_script( 'jqueryjs', 'https://code.jquery.com/jquery-3.2.1.slim.min.js', array(), '', true);
  wp_enqueue_script( 'jqueryjs', 'https://code.jquery.com/jquery-1.11.1.min.js', array(), '', true);
  wp_enqueue_script( 'bootstrapjs', 'https://maxcdn.bootstrapcdn.com/bootstrap/3.3.0/js/bootstrap.min.js', array(), '', true);
  wp_enqueue_script( 'custom', get_template_directory_uri().'/asset/js/custom.min.js', array(), '', true);
  wp_enqueue_script( 'owl', get_template_directory_uri().'/asset/js/owl-carousel.js', array(), '', true);
  
}
add_action( 'wp_enqueue_scripts', 'immindia_content_theme_scripts' );

/*
    =============================================
      Register for Social Media
    =============================================
*/
function social_links( $wp_customize ) {

    $wp_customize->add_section( 'my_social_links' , array(
        'title'      => __( 'Social Links' ),
        'priority'   => 30,
    ));

    $wp_customize->add_setting( 'myfb_links', array());
    $wp_customize->add_control( new WP_Customize_Control(
        $wp_customize,
        'my_fb_items_control',
            array(
                'label'      => __( 'Facebook' ),
                'section'    => 'my_social_links',
                'settings'   => 'myfb_links',
                'priority'   => 1
            )
        )
    );

    $wp_customize->add_setting( 'mytwit_links', array());
    $wp_customize->add_control( new WP_Customize_Control(
        $wp_customize,
        'my_twit_items_control',
            array(
                'label'      => __( 'Twitter' ),
                'section'    => 'my_social_links',
                'settings'   => 'mytwit_links',
                'priority'   => 1
            )
        )
    );
    
    $wp_customize->add_setting( 'mylind_links', array());
    $wp_customize->add_control( new WP_Customize_Control(
        $wp_customize,
        'my_lind_items_control',
            array(
                'label'      => __( 'Linkedin' ),
                'section'    => 'my_social_links',
                'settings'   => 'mylind_links',
                'priority'   => 1
            )
        )
    );

    $wp_customize->add_setting( 'myinst_links', array());
    $wp_customize->add_control( new WP_Customize_Control(
        $wp_customize,
        'my_inst_items_control',
            array(
                'label'      => __( 'Instagram' ),
                'section'    => 'my_social_links',
                'settings'   => 'myinst_links',
                'priority'   => 1
            )
        )
    );

    $wp_customize->add_setting( 'applynow_links', array());
    $wp_customize->add_control( new WP_Customize_Control(
        $wp_customize,
        'my_apply_items_control',
            array(
                'label'      => __( 'Apply Now' ),
                'section'    => 'my_social_links',
                'settings'   => 'applynow_links',
                'priority'   => 1
            )
        )
    );

    $wp_customize->add_setting( 'paynow_links', array());
    $wp_customize->add_control( new WP_Customize_Control(
        $wp_customize,
        'my_pay_items_control',
            array(
                'label'      => __( 'Pay Now' ),
                'section'    => 'my_social_links',
                'settings'   => 'paynow_links',
                'priority'   => 1
            )
        )
    );

}
add_action( 'customize_register', 'social_links' );

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require get_template_directory() . '/inc/jetpack.php';
}

