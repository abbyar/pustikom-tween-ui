<?php
/**
 * PUSTIKOM Tween Studio — Theme Functions
 *
 * @package Pustikom_Tween_UI
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PKTWEEN_VERSION', '1.0.23' );
define( 'PKTWEEN_DIR', get_template_directory() );
define( 'PKTWEEN_URI', get_template_directory_uri() );

/**
 * Theme setup.
 */
function pktween_theme_setup() {
	load_theme_textdomain( 'pustikom-tween-ui', PKTWEEN_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'customize-selective-refresh-widgets' );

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
			'navigation-widgets',
		)
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 72,
			'width'       => 260,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_image_size( 'pktween-card', 720, 460, true );
	add_image_size( 'pktween-featured', 1280, 680, true );

	register_nav_menus(
		array(
			'primary'       => esc_html__( 'Menu Utama (Navbar Pill Glide)', 'pustikom-tween-ui' ),
			'footer_portal' => esc_html__( 'Footer — Portal Layanan', 'pustikom-tween-ui' ),
			'footer_links'  => esc_html__( 'Footer — Tautan Cepat', 'pustikom-tween-ui' ),
		)
	);
}
add_action( 'after_setup_theme', 'pktween_theme_setup' );

/**
 * Set content width.
 */
function pktween_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'pktween_content_width', 1240 );
}
add_action( 'after_setup_theme', 'pktween_content_width', 0 );

/**
 * Enqueue Google Fonts, GSAP 3 + ScrollTrigger + MotionPathPlugin, and Theme Assets.
 */
function pktween_enqueue_assets() {
	wp_enqueue_style(
		'pktween-fonts',
		'https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Outfit:wght@300;400;500;600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'pktween-main',
		PKTWEEN_URI . '/assets/css/tween-ui.css',
		array( 'pktween-fonts' ),
		PKTWEEN_VERSION
	);

	// Dynamic layout width, button radius, & accent color tokens from Customizer.
	$container_width    = function_exists( 'pktween_get_resolved_container_width' ) ? pktween_get_resolved_container_width() : '100%';
	$navbar_match_width = (bool) pktween_get_option( 'navbar_match_width', true );
	$navbar_width       = $navbar_match_width ? $container_width : '100%';
	$button_radius      = function_exists( 'pktween_get_resolved_button_radius' ) ? pktween_get_resolved_button_radius() : '9999px';

	$inline_css = sprintf(
		':root,[data-theme="dark"],[data-theme="light"]{--tw-container:%1$s;--tw-navbar-width:%2$s;--tw-btn-radius:%3$s;}',
		esc_attr( $container_width ),
		esc_attr( $navbar_width ),
		esc_attr( $button_radius )
	);

	if ( function_exists( 'pktween_resolve_accent_tokens' ) && 'lime' !== pktween_get_option( 'accent_preset', 'lime' ) ) {
		$tokens     = pktween_resolve_accent_tokens();
		$dark_vars  = '';
		$light_vars = '';
		foreach ( $tokens['dark'] as $prop => $val ) {
			$dark_vars .= sprintf( '%s:%s;', $prop, esc_attr( $val ) );
		}
		foreach ( $tokens['light'] as $prop => $val ) {
			$light_vars .= sprintf( '%s:%s;', $prop, esc_attr( $val ) );
		}
		$inline_css .= ':root,[data-theme="dark"]{' . $dark_vars . '}[data-theme="light"]{' . $light_vars . '}';
	}

	wp_add_inline_style( 'pktween-main', $inline_css );

	wp_enqueue_style(
		'pktween-style',
		get_stylesheet_uri(),
		array( 'pktween-main' ),
		PKTWEEN_VERSION
	);

	// GSAP 3 Core + ScrollTrigger + MotionPathPlugin (required for Tween UI components).
	wp_enqueue_script(
		'gsap-core',
		'https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js',
		array(),
		'3.12.7',
		true
	);

	wp_enqueue_script(
		'gsap-scrolltrigger',
		'https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js',
		array( 'gsap-core' ),
		'3.12.7',
		true
	);

	wp_enqueue_script(
		'gsap-motionpath',
		'https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/MotionPathPlugin.min.js',
		array( 'gsap-core' ),
		'3.12.7',
		true
	);

	wp_enqueue_script(
		'pktween-motion',
		PKTWEEN_URI . '/assets/js/tween-ui.js',
		array( 'gsap-core', 'gsap-scrolltrigger', 'gsap-motionpath' ),
		PKTWEEN_VERSION,
		true
	);

	$button_style       = function_exists( 'pktween_sanitize_button_style' ) ? pktween_sanitize_button_style( pktween_get_option( 'button_style', 'shiny' ) ) : 'shiny';
	$button_shape       = function_exists( 'pktween_sanitize_button_shape' ) ? pktween_sanitize_button_shape( pktween_get_option( 'button_shape', 'pill' ) ) : 'pill';
	$button_magnetic    = (bool) pktween_get_option( 'button_magnetic', true );
	$button_apply_posts = (bool) pktween_get_option( 'button_apply_posts', true );

	wp_localize_script(
		'pktween-motion',
		'pktweenButtonConfig',
		array(
			'style'      => $button_style,
			'shape'      => $button_shape,
			'magnetic'   => $button_magnetic,
			'applyPosts' => $button_apply_posts,
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'pktween_enqueue_assets' );

/**
 * Prevent flash of wrong color scheme before CSS renders.
 * Defaults to Dark Studio mode (signature Tween UI aesthetic) unless user switched to Light.
 */
function pktween_theme_init_script() {
	?>
	<script>
		(function() {
			try {
				var saved = localStorage.getItem('pktw-theme') || localStorage.getItem('pktween-theme');
				var theme = saved ? saved : 'dark';
				document.documentElement.setAttribute('data-theme', theme);
			} catch (e) {
				document.documentElement.setAttribute('data-theme', 'dark');
			}
		})();
	</script>
	<?php
}
add_action( 'wp_head', 'pktween_theme_init_script', 1 );

/**
 * Register widget areas.
 */
function pktween_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar Berita & Artikel', 'pustikom-tween-ui' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Widget yang tampil di halaman berita, kategori, dan artikel.', 'pustikom-tween-ui' ),
			'before_widget' => '<section id="%1$s" class="tw-widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h3 class="tw-widget-title">',
			'after_title'   => '</h3>',
		)
	);
}
add_action( 'widgets_init', 'pktween_widgets_init' );

/**
 * Elementor Pro Theme Builder locations support.
 */
function pktween_register_elementor_locations( $elementor_theme_manager ) {
	$elementor_theme_manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'pktween_register_elementor_locations' );

/**
 * Helper: Check whether a post/page is built with Elementor.
 *
 * @param int|null $post_id Post ID.
 * @return bool
 */
function pktween_is_elementor_page( $post_id = null ) {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return false;
	}
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! $post_id ) {
		return false;
	}
	$document = \Elementor\Plugin::$instance->documents->get( $post_id );
	return $document && $document->is_built_with_elementor();
}

/**
 * Alias for pktween_is_elementor_page().
 *
 * @param int|null $post_id Post ID.
 * @return bool
 */
function pktw_is_elementor_page( $post_id = null ) {
	return pktween_is_elementor_page( $post_id );
}

/**
 * Custom body classes.
 *
 * @param array $classes Existing body classes.
 * @return array
 */
function pktween_body_classes( $classes ) {
	if ( is_singular() && pktween_is_elementor_page() ) {
		$classes[] = 'tw-elementor-page';
	}
	if ( is_front_page() ) {
		$classes[] = 'tw-front-page';
	}

	$btn_style = function_exists( 'pktween_sanitize_button_style' ) ? pktween_sanitize_button_style( pktween_get_option( 'button_style', 'shiny' ) ) : 'shiny';
	$btn_shape = function_exists( 'pktween_sanitize_button_shape' ) ? pktween_sanitize_button_shape( pktween_get_option( 'button_shape', 'pill' ) ) : 'pill';
	$classes[] = 'tw-btn-style-' . sanitize_html_class( $btn_style );
	$classes[] = 'tw-btn-shape-' . sanitize_html_class( $btn_shape );
	$classes[] = pktween_get_option( 'button_magnetic', true ) ? 'tw-btn-magnetic-on' : 'tw-btn-magnetic-off';

	if ( pktween_get_option( 'button_apply_posts', true ) ) {
		$classes[] = 'tw-btn-posts-on';
	}

	return $classes;
}
add_filter( 'body_class', 'pktween_body_classes' );

/**
 * Excerpt length & suffix.
 */
function pktween_excerpt_length() {
	return 20;
}
add_filter( 'excerpt_length', 'pktween_excerpt_length' );

function pktween_excerpt_more() {
	return '&hellip;';
}
add_filter( 'excerpt_more', 'pktween_excerpt_more' );

/**
 * Sanitize archive posts-per-page setting (multiples of 3 for balanced 3-column grid).
 *
 * @param mixed $value Raw value.
 * @return string
 */
function pktween_sanitize_archive_posts_per_page( $value ) {
	$allowed = array( '6', '9', '12', '15', '18' );
	$val     = (string) absint( $value );
	return in_array( $val, $allowed, true ) ? $val : '9';
}

/**
 * Enforce balanced multiple-of-3 posts per page on archive, blog index, and search listings.
 *
 * @param WP_Query $query Main query instance.
 */
function pktween_set_archive_posts_per_page( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_archive() || $query->is_home() || $query->is_search() ) {
		$per_page = absint( pktween_get_option( 'archive_posts_per_page', 9 ) );
		if ( $per_page > 0 ) {
			$query->set( 'posts_per_page', $per_page );
		}
	}
}
add_action( 'pre_get_posts', 'pktween_set_archive_posts_per_page' );

/**
 * Load theme includes.
 */
require_once PKTWEEN_DIR . '/inc/template-tags.php';
require_once PKTWEEN_DIR . '/inc/customizer.php';
require_once PKTWEEN_DIR . '/inc/team-cpt.php';
require_once PKTWEEN_DIR . '/inc/services-cpt.php';
require_once PKTWEEN_DIR . '/inc/auto-setup.php';
require_once PKTWEEN_DIR . '/inc/theme-updater.php';
