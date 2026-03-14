<?php
/**
 * Miratus Ltd Theme Functions
 *
 * @package Miratus
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MIRATUS_VERSION', '1.0.0' );
define( 'MIRATUS_DIR', get_template_directory() );
define( 'MIRATUS_URI', get_template_directory_uri() );

// Include fallback menu
require_once MIRATUS_DIR . '/inc/fallback-menu.php';

/**
 * Theme Setup
 */
function miratus_setup() {
	// Add title tag support
	add_theme_support( 'title-tag' );

	// Add post thumbnails
	add_theme_support( 'post-thumbnails' );

	// Add HTML5 support
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	// Add custom logo support
	add_theme_support( 'custom-logo', array(
		'height'      => 46,
		'width'       => 46,
		'flex-width'  => true,
		'flex-height' => true,
	) );

	// Register navigation menus
	register_nav_menus( array(
		'primary'    => __( 'Primary Menu', 'miratus' ),
		'footer-1'   => __( 'Footer Services Menu', 'miratus' ),
		'footer-2'   => __( 'Footer Quick Links Menu', 'miratus' ),
	) );

	// Set content width
	if ( ! isset( $content_width ) ) {
		$content_width = 1200;
	}
}
add_action( 'after_setup_theme', 'miratus_setup' );

/**
 * Enqueue Styles and Scripts
 */
function miratus_enqueue_assets() {
	// Google Fonts
	wp_enqueue_style(
		'miratus-google-fonts',
		'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Inter:wght@300;400;500;600;700&display=swap',
		array(),
		null
	);

	// Font Awesome
	wp_enqueue_style(
		'miratus-font-awesome',
		'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css',
		array(),
		'6.5.1'
	);

	// Main theme stylesheet (style.css for WP recognition)
	wp_enqueue_style(
		'miratus-style',
		get_stylesheet_uri(),
		array(),
		MIRATUS_VERSION
	);

	// Theme CSS
	wp_enqueue_style(
		'miratus-theme',
		MIRATUS_URI . '/assets/css/theme.css',
		array( 'miratus-google-fonts', 'miratus-font-awesome' ),
		MIRATUS_VERSION
	);

	// Theme JS
	wp_enqueue_script(
		'miratus-theme',
		MIRATUS_URI . '/assets/js/theme.js',
		array(),
		MIRATUS_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'miratus_enqueue_assets' );

/**
 * Register Widget Areas
 */
function miratus_widgets_init() {
	register_sidebar( array(
		'name'          => __( 'Footer Widget Area', 'miratus' ),
		'id'            => 'footer-widgets',
		'description'   => __( 'Add widgets to the footer area.', 'miratus' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget-title">',
		'after_title'   => '</h4>',
	) );
}
add_action( 'widgets_init', 'miratus_widgets_init' );

/**
 * Custom Nav Walker for Primary Menu with Dropdowns
 */
class Miratus_Nav_Walker extends Walker_Nav_Menu {

	public function start_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '<ul class="dropdown">';
	}

	public function end_lvl( &$output, $depth = 0, $args = null ) {
		$output .= '</ul>';
	}

	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$has_children = in_array( 'menu-item-has-children', $classes );

		$li_classes = '';
		if ( $has_children && $depth === 0 ) {
			$li_classes = ' class="has-dropdown"';
		}

		$output .= '<li' . $li_classes . '>';

		$attributes = '';
		if ( ! empty( $item->url ) ) {
			$attributes .= ' href="' . esc_attr( $item->url ) . '"';
		}

		// Add CTA class to last menu item if it has 'cta' class
		$link_classes = '';
		if ( in_array( 'menu-cta', $classes ) ) {
			$link_classes = ' class="nav-cta"';
		}

		$output .= '<a' . $attributes . $link_classes . '>';
		$output .= esc_html( $item->title );

		if ( $has_children && $depth === 0 ) {
			$output .= ' <i class="fas fa-chevron-down"></i>';
		}

		$output .= '</a>';
	}

	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= '</li>';
	}
}

/**
 * Customizer Settings
 */
function miratus_customize_register( $wp_customize ) {

	// === Contact Info Section ===
	$wp_customize->add_section( 'miratus_contact', array(
		'title'    => __( 'Contact Information', 'miratus' ),
		'priority' => 30,
	) );

	// Phone
	$wp_customize->add_setting( 'miratus_phone', array(
		'default'           => '(780) 807-3664',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'miratus_phone', array(
		'label'   => __( 'Phone Number', 'miratus' ),
		'section' => 'miratus_contact',
		'type'    => 'text',
	) );

	// Email
	$wp_customize->add_setting( 'miratus_email', array(
		'default'           => 'info@miratusltd.ca',
		'sanitize_callback' => 'sanitize_email',
	) );
	$wp_customize->add_control( 'miratus_email', array(
		'label'   => __( 'Email Address', 'miratus' ),
		'section' => 'miratus_contact',
		'type'    => 'email',
	) );

	// Address
	$wp_customize->add_setting( 'miratus_address', array(
		'default'           => '17943 59 St NW, Edmonton, AB T5Y 3W8, Canada',
		'sanitize_callback' => 'sanitize_text_field',
	) );
	$wp_customize->add_control( 'miratus_address', array(
		'label'   => __( 'Address', 'miratus' ),
		'section' => 'miratus_contact',
		'type'    => 'text',
	) );

	// === Social Links Section ===
	$wp_customize->add_section( 'miratus_social', array(
		'title'    => __( 'Social Media Links', 'miratus' ),
		'priority' => 35,
	) );

	$social_platforms = array( 'facebook', 'instagram', 'linkedin' );
	foreach ( $social_platforms as $platform ) {
		$wp_customize->add_setting( 'miratus_' . $platform, array(
			'default'           => '#',
			'sanitize_callback' => 'esc_url_raw',
		) );
		$wp_customize->add_control( 'miratus_' . $platform, array(
			'label'   => ucfirst( $platform ) . ' URL',
			'section' => 'miratus_social',
			'type'    => 'url',
		) );
	}

	// === WPForms Section ===
	$wp_customize->add_section( 'miratus_forms', array(
		'title'       => __( 'WPForms Integration', 'miratus' ),
		'priority'    => 40,
		'description' => __( 'Enter your WPForms shortcodes to display forms on the site.', 'miratus' ),
	) );

	// Contact Form Shortcode
	$wp_customize->add_setting( 'miratus_contact_form', array(
		'default'           => '[wpforms id="839"]',
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'miratus_contact_form', array(
		'label'       => __( 'Contact Form Shortcode', 'miratus' ),
		'description' => __( 'Paste your WPForms shortcode here, e.g. [wpforms id="839"]', 'miratus' ),
		'section'     => 'miratus_forms',
		'type'        => 'text',
	) );

	// Newsletter Form Shortcode
	$wp_customize->add_setting( 'miratus_newsletter_form', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'miratus_newsletter_form', array(
		'label'       => __( 'Newsletter Form Shortcode', 'miratus' ),
		'description' => __( 'Paste a WPForms shortcode for newsletter signup (optional).', 'miratus' ),
		'section'     => 'miratus_forms',
		'type'        => 'text',
	) );

	// Hire Form Shortcode
	$wp_customize->add_setting( 'miratus_hire_form', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'miratus_hire_form', array(
		'label'       => __( 'Hire/Family Application Form Shortcode', 'miratus' ),
		'description' => __( 'Paste a WPForms shortcode for family applications (optional).', 'miratus' ),
		'section'     => 'miratus_forms',
		'type'        => 'text',
	) );

	// Job Application Form Shortcode
	$wp_customize->add_setting( 'miratus_job_form', array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post',
	) );
	$wp_customize->add_control( 'miratus_job_form', array(
		'label'       => __( 'Job Application Form Shortcode', 'miratus' ),
		'description' => __( 'Paste a WPForms shortcode for job seekers (optional).', 'miratus' ),
		'section'     => 'miratus_forms',
		'type'        => 'text',
	) );
}
add_action( 'customize_register', 'miratus_customize_register' );

/**
 * Helper: Get theme mod with fallback
 */
function miratus_get_option( $key, $default = '' ) {
	return get_theme_mod( 'miratus_' . $key, $default );
}
