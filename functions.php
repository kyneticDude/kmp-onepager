<?php
/**
 * livi functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package livi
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
function livi_setup() {
	/*
		* Make theme available for translation.
		* Translations can be filed in the /languages/ directory.
		* If you're building a theme based on livi, use a find and replace
		* to change 'livi' to the name of your theme in all the template files.
		*/
	load_theme_textdomain( 'livi', get_template_directory() . '/languages' );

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
			'menu-1' => esc_html__( 'Primary', 'livi' ),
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
			'livi_custom_background_args',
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
add_action( 'after_setup_theme', 'livi_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function livi_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'livi_content_width', 640 );
}
add_action( 'after_setup_theme', 'livi_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function livi_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'livi' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'livi' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'livi_widgets_init' );

/**
 * Enqueue scripts and styles.
 */
function livi_scripts() {
	wp_enqueue_style( 'livi-style', get_stylesheet_uri(), array(), _S_VERSION );
	wp_style_add_data( 'livi-style', 'rtl', 'replace' );

	// Custom Styles
	wp_enqueue_style('open-sans', 'https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700&display=swap', false);
	wp_enqueue_style( 'dashlite', get_template_directory_uri() . '/assets/css/dashlite.css', false, '1.0', 'all');
	wp_enqueue_style( 'livistyles', get_template_directory_uri() . '/assets/css/theme.css', false, '1.0', 'all');
	wp_enqueue_style('swiper-css', 'https://unpkg.com/swiper/swiper-bundle.min.css', array(), null, 'all');

	wp_enqueue_script( 'livi-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true );

	wp_enqueue_script( 'bundle', get_template_directory_uri() . '/assets/js/bundle.js', array( 'jquery' ), 1.1, true);
	wp_enqueue_script( 'scripts', get_template_directory_uri() . '/assets/js/scripts.js', array( 'jquery' ), 1.1, true);
	wp_enqueue_script('swiper', 'https://unpkg.com/swiper/swiper-bundle.min.js', array(), null, true);
	wp_enqueue_script( 'custom-scripts', get_template_directory_uri() . '/assets/js/custom.js', array( 'jquery', 'swiper' ), null, true);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'livi_scripts' );


/**
 * Implement Custom Logo class change.
 */
function custom_logo_output($html) {
	$html = str_replace('custom-logo-link', 'logo-link', $html);
	$html = str_replace('custom-logo', 'logo-img', $html);
	return $html;
}
add_filter('get_custom_logo', 'custom_logo_output');

function custom_theme_add_video_meta_boxes() {
    add_meta_box(
        'video_url_meta_box',          // Unique ID
        'Video URL',                   // Box title
        'custom_theme_video_url_meta_box_html', // Content callback, must be of type callable
        'video'                        // Post type
    );
}

add_action('add_meta_boxes', 'custom_theme_add_video_meta_boxes');

function custom_theme_video_url_meta_box_html($post) {
    $value = get_post_meta($post->ID, '_video_url', true);
    ?>
    <label for="video_url">YouTube Video URL</label>
    <input type="url" id="video_url" name="video_url" value="<?php echo esc_attr($value); ?>" size="25" />
    <?php
}

function custom_theme_save_video_meta_box_data($post_id) {
    if (array_key_exists('video_url', $_POST)) {
        update_post_meta($post_id, '_video_url', sanitize_text_field($_POST['video_url']));
    }
}

add_action('save_post', 'custom_theme_save_video_meta_box_data');

/**
 * Hide admin bar from logged in users except for Admins
 */
function remove_admin_bar() {
	if (!current_user_can('administrator') && !is_admin()) {
		show_admin_bar(false);
	}
}
// add_action('after_setup_theme', 'remove_admin_bar');


/**
 * Only Show My Tickets when logged In
 */
function add_my_tickets_link($items, $args) {
    // Check if the user is logged in
    if (is_user_logged_in() && $args->theme_location == 'Primary') {
        $my_tickets_link = '<li><a href="' . esc_url(site_url('/my-tickets/')) . '">My Tickets</a></li>';
        $items .= $my_tickets_link;
    }
    return $items;
}
add_filter('wp_nav_menu_items', 'add_my_tickets_link', 10, 2);

/**
 * Active class control for Nav Menu
 */
function remove_default_active_class($classes, $item) {
    // Remove the default 'current-menu-item' class
    $classes = array_diff($classes, array('current-menu-item'));

    // Custom logic to add 'active' class
    global $wp;
    $current_url = home_url(add_query_arg(array(), $wp->request));
    $menu_url = $item->url;

    // Apply 'active' class to the current menu item
    if ($current_url == $menu_url) {
        $classes[] = 'active';
    }

    // Check for one-page sections (e.g., #section)
    if (strpos($menu_url, '#') !== false && strpos($current_url, $menu_url) !== false) {
        $classes[] = 'active';
    }

    return $classes;
}
add_filter('nav_menu_css_class', 'remove_default_active_class', 10, 2);



/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Implement the Custom Post TYpe feature.
 */
require get_template_directory() . '/inc/custom-post-types.php';

/**
 * Nav Walker Class
 */
require get_template_directory() . '/inc/class-custom-walker-nav-menu.php';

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

