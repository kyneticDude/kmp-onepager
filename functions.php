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
	wp_enqueue_script('active-navigation', get_template_directory_uri() . '/assets/js/active-navigation.js', array('jquery'), '1.0.0', true);
	wp_enqueue_script('mobile-scroll-effects', get_template_directory_uri() . '/assets/js/mobile-scroll-effects.js', array('jquery'), '1.0.0', true);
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
 * Change "Support" to "My Support" in the navigation when user is logged in
 */
function modify_support_menu_item($items, $args) {
    // Only target the main navigation menu
    if ($args->theme_location !== 'menu-1') {
        return $items;
    }

    // Check if user is logged in
    if (is_user_logged_in()) {
        // Find the Support link in the menu HTML and replace its text
        // This uses regular expression to target only the text within the Support link
        $items = preg_replace(
            '/<a([^>]*href=["\'][^"\']*submit-ticket[^"\']*["\'][^>]*)>(.*?)Support(.*?)<\/a>/i',
            '<a$1>$2My Support$3</a>',
            $items
        );
    }

    return $items;
}
add_filter('wp_nav_menu_items', 'modify_support_menu_item', 20, 2);

/**
 * Add logout link to the menu for logged-in users
 */
function add_logout_link($items, $args) {
    // Only target the main navigation menu
    if ($args->theme_location !== 'menu-1') {
        return $items;
    }

    // Check if user is logged in
    if (is_user_logged_in()) {
        // Get the URL for the submit-ticket page to redirect after logout
        $submit_ticket_url = site_url('/submit-ticket/');

        // Create logout URL with redirect
        $logout_url = wp_logout_url($submit_ticket_url);

        // Create the logout link with the same structure as other menu items
        $logout_link = '<li class="nk-menu-item nk-logout_link">';
        $logout_link .= '<a href="' . esc_url($logout_url) . '" class="nk-menu-link">';
        $logout_link .= '<span class="nk-menu-text">Logout</span>';
        $logout_link .= '</a>';
        $logout_link .= '</li>';

        // Append the logout link to the menu
        $items .= $logout_link;
    }

    return $items;
}
add_filter('wp_nav_menu_items', 'add_logout_link', 99, 2);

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
 * Override WordPress's current-menu-item class to fix the home link always being active
 * and provide special handling for ticket/support pages
 */
function fix_menu_active_classes($classes, $item) {
    // First, remove WordPress default active classes
    $classes = array_diff($classes, array('current-menu-item', 'current_page_item', 'current-menu-ancestor', 'current-page-ancestor'));

    // Special handling for ticket/support pages
    $is_ticket_link = strpos($item->url, '/submit-ticket') !== false;
    $on_ticket_page = isset($_SERVER['REQUEST_URI']) &&
                     (strpos($_SERVER['REQUEST_URI'], '/ticket') !== false ||
                      preg_match('/-ticket/', $_SERVER['REQUEST_URI']));

    if ($is_ticket_link && $on_ticket_page) {
        // If this is the support/ticket link and we're on any ticket page
        $classes[] = 'active';
        $classes[] = 'current-page';
        return $classes;
    }

    // If this is the home link
    $is_home_link = rtrim($item->url, '/') == home_url() || rtrim($item->url, '/') == home_url('/');

    if ($is_home_link) {
        // Only mark home as active if we're on the home page AND there's no hash in the URL
        if ((is_front_page() || is_home()) && !isset($_SERVER['QUERY_STRING']) && !strpos($_SERVER['REQUEST_URI'], '#')) {
            $classes[] = 'active';
            $classes[] = 'current-page';
        }
    } else {
        // Handle regular pages - compare current URL with menu item URL
        $current_url = rtrim(home_url(add_query_arg(array(), isset($_SERVER['REQUEST_URI']) ? $_SERVER['REQUEST_URI'] : '')), '/');
        $item_url = rtrim($item->url, '/');

        // Only exact matches get the active class
        if ($current_url == $item_url) {
            $classes[] = 'active';
            $classes[] = 'current-page';
        }
    }

    return $classes;
}
// Using high priority (20) to make sure it runs after other class filters
add_filter('nav_menu_css_class', 'fix_menu_active_classes', 20, 2);

/**
 * Add body classes for special page types to help with JS targeting
 */
function add_special_body_classes($classes) {
    // Add class for pages with hash in URL
    if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '#') !== false) {
        $classes[] = 'has-hash-url';
    }

    // Add class for ticket-related pages
    if (isset($_SERVER['REQUEST_URI']) &&
       (strpos($_SERVER['REQUEST_URI'], '/ticket') !== false ||
        preg_match('/-ticket/', $_SERVER['REQUEST_URI']))) {
        $classes[] = 'ticket-page';
    }

    return $classes;
}
add_filter('body_class', 'add_special_body_classes');

/**
 * Add body class if we have hash in URL to help with JS targeting
 */
function add_hash_body_class($classes) {
    if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '#') !== false) {
        $classes[] = 'has-hash-url';
    }
    return $classes;
}
add_filter('body_class', 'add_hash_body_class');

/**
 * Add body class for ticket pages
 */
function add_ticket_body_class($classes) {
    if (isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], '-ticket') !== false) {
        $classes[] = 'ticket-page';
    }
    return $classes;
}
add_filter('body_class', 'add_ticket_body_class');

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

