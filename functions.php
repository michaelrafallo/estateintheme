<?php
/**
 * Estatein Theme Functions
 *
 * @package Estatein
 * @since 1.0.0
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Include custom walkers
require_once get_template_directory() . '/inc/class-walker-footer-nav.php';

/**
 * Theme Setup
 */
function estatein_setup() {
	// Add theme support for various features
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'script',
		'style',
	) );
	add_theme_support( 'custom-logo', array(
		'height'      => 35,
		'width'       => 150,
		'flex-height' => true,
		'flex-width'  => true,
	) );
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Disable Gutenberg/Block Editor - Use Classic Editor
	add_filter( 'use_block_editor_for_post', '__return_false', 10 );
	add_filter( 'use_block_editor_for_post_type', '__return_false', 10 );

	// Register navigation menus
	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'estatein' ),
		'footer'  => esc_html__( 'Footer Menu', 'estatein' ),
	) );

	// Set content width
	$GLOBALS['content_width'] = 1596;
}
add_action( 'after_setup_theme', 'estatein_setup' );

/**
 * Enqueue Scripts and Styles
 */
function estatein_scripts() {
	$theme_version = wp_get_theme()->get( 'Version' );
	if ( ! $theme_version ) {
		$theme_version = '1.0.0';
	}
	$assets_url    = get_template_directory_uri() . '/assets';

	// Enqueue styles (from root style.css)
	wp_enqueue_style(
		'estatein-style',
		get_stylesheet_uri(),
		array(),
		$theme_version
	);

	// Enqueue Google Fonts
	wp_enqueue_style(
		'estatein-fonts',
		'https://fonts.googleapis.com/css2?family=Urbanist:wght@400;500;600;700&display=swap',
		array(),
		null
	);

	// Enqueue scripts
	wp_enqueue_script(
		'estatein-main',
		$assets_url . '/js/main.js',
		array(),
		$theme_version,
		true
	);

	// Add script attributes for performance
	wp_script_add_data( 'estatein-main', 'defer', true );

	// Localize script for AJAX (if needed)
	wp_localize_script( 'estatein-main', 'estateinData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'estatein-nonce' ),
	) );

	// Enqueue comment reply script on single posts
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'estatein_scripts' );

/**
 * Register Widget Areas
 */
function estatein_widgets_init() {
	register_sidebar( array(
		'name'          => esc_html__( 'Sidebar', 'estatein' ),
		'id'            => 'sidebar-1',
		'description'   => esc_html__( 'Add widgets here.', 'estatein' ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'   => '<h2 class="widget-title">',
		'after_title'    => '</h2>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Footer Widget Area', 'estatein' ),
		'id'            => 'footer-1',
		'description'   => esc_html__( 'Add footer widgets here.', 'estatein' ),
		'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'   => '<h3 class="footer-widget-title">',
		'after_title'    => '</h3>',
	) );
}
add_action( 'widgets_init', 'estatein_widgets_init' );

/**
 * Security: Remove WordPress version from head
 */
function estatein_remove_version() {
	return '';
}
add_filter( 'the_generator', 'estatein_remove_version' );

/**
 * Security: Disable XML-RPC
 */
add_filter( 'xmlrpc_enabled', '__return_false' );

/**
 * Security: Remove RSD link
 */
remove_action( 'wp_head', 'rsd_link' );

/**
 * Security: Remove wlwmanifest link
 */
remove_action( 'wp_head', 'wlwmanifest_link' );

/**
 * Security: Remove shortlink
 */
remove_action( 'wp_head', 'wp_shortlink_wp_head' );

/**
 * Custom Excerpt Length
 */
function estatein_excerpt_length( $length ) {
	return 30;
}
add_filter( 'excerpt_length', 'estatein_excerpt_length' );

/**
 * Custom Excerpt More
 */
function estatein_excerpt_more( $more ) {
	return '...';
}
add_filter( 'excerpt_more', 'estatein_excerpt_more' );

/**
 * Add preconnect for Google Fonts
 */
function estatein_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
		$urls[] = array(
			'href' => 'https://fonts.googleapis.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'estatein_resource_hints', 10, 2 );

/**
 * Add async/defer attributes to scripts
 */
function estatein_script_loader_tag( $tag, $handle, $src ) {
	$defer_scripts = array( 'estatein-main' );
	
	if ( in_array( $handle, $defer_scripts, true ) ) {
		return str_replace( ' src', ' defer src', $tag );
	}
	
	return $tag;
}
add_filter( 'script_loader_tag', 'estatein_script_loader_tag', 10, 3 );

/**
 * Sanitize file name on upload
 * Note: Removed to prevent infinite recursion - WordPress already sanitizes file names
 * If you need custom sanitization, remove the filter before calling sanitize_file_name()
 */

/**
 * Add body classes
 */
function estatein_body_classes( $classes ) {
	// Add page slug if it doesn't exist
	if ( is_singular() ) {
		global $post;
		if ( isset( $post->post_name ) ) {
			$classes[] = 'page-' . $post->post_name;
		}
	}

	// Add class for sticky header
	$classes[] = 'has-sticky-header';

	return $classes;
}
add_filter( 'body_class', 'estatein_body_classes' );

/**
 * Custom Logo URL
 */
function estatein_custom_logo_url() {
	$custom_logo_id = get_theme_mod( 'custom_logo' );
	if ( $custom_logo_id ) {
		return wp_get_attachment_image_url( $custom_logo_id, 'full' );
	}
	return get_template_directory_uri() . '/assets/images/logo.png';
}

/**
 * Get Theme Option Helper
 */
function estatein_get_option( $option, $default = false ) {
	return get_theme_mod( $option, $default );
}

/**
 * Escape and return theme asset URL
 */
function estatein_asset_url( $path ) {
	return esc_url( get_template_directory_uri() . '/assets/' . ltrim( $path, '/' ) );
}

/**
 * Get Social Media Links (can be customized via theme options)
 */
function estatein_get_social_links() {
	return apply_filters( 'estatein_social_links', array(
		'facebook'  => '#',
		'linkedin'  => '#',
		'twitter'   => '#',
		'youtube'   => '#',
	) );
}

/**
 * Get ACF field value from home page/options
 * 
 * @param string $field_name The ACF field name
 * @param mixed  $default    Default value if field is empty
 * @return mixed Field value or default
 */
function estatein_get_home_field( $field_name, $default = '' ) {
	// Check if ACF is active
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}

	$value = false;

	// Try to get from page with slug "home" first (as specified by user)
	$home_page = get_page_by_path( 'home' );
	if ( $home_page ) {
		$value = get_field( $field_name, $home_page->ID );
		if ( $value !== false && $value !== null && $value !== '' ) {
			return $value;
		}
	}

	// Try to get from ACF Options Page (if using ACF Options)
	$value = get_field( $field_name, 'option' );
	if ( $value !== false && $value !== null && $value !== '' ) {
		return $value;
	}

	// Try to get from front page as fallback
	if ( get_option( 'page_on_front' ) ) {
		$value = get_field( $field_name, get_option( 'page_on_front' ) );
		if ( $value !== false && $value !== null && $value !== '' ) {
			return $value;
		}
	}

	return $default;
}

/**
 * Get ACF image field and return URL
 * 
 * @param string $field_name The ACF field name
 * @param string $size       Image size (default: 'full')
 * @param string $default    Default image URL
 * @return string Image URL
 */
function estatein_get_home_image( $field_name, $size = 'full', $default = '' ) {
	$image = estatein_get_home_field( $field_name, '' );
	
	// If no ACF value, return default
	if ( empty( $image ) || $image === false || $image === null ) {
		return $default;
	}
	
	if ( is_array( $image ) ) {
		// ACF returns image as array
		if ( isset( $image['url'] ) ) {
			return $image['url'];
		} elseif ( isset( $image['ID'] ) ) {
			$image_url = wp_get_attachment_image_url( $image['ID'], $size );
			return $image_url ? $image_url : $default;
		}
	} elseif ( is_numeric( $image ) ) {
		// Image ID
		$image_url = wp_get_attachment_image_url( $image, $size );
		return $image_url ? $image_url : $default;
	} elseif ( is_string( $image ) && ! empty( $image ) ) {
		// Direct URL
		return $image;
	}
	
	return $default;
}

/**
 * Debug function to check ACF field values (remove in production)
 * Add ?debug_acf=1 to URL to see ACF field values
 */
function estatein_debug_acf_fields() {
	if ( ! isset( $_GET['debug_acf'] ) || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	
	if ( ! function_exists( 'get_field' ) ) {
		echo '<div style="padding: 20px; background: #f0f0f0; margin: 20px;">';
		echo '<h3>ACF Debug: ACF Plugin Not Active</h3>';
		echo '</div>';
		return;
	}
	
	$fields = array(
		'announcement',
		'announcement_url',
		'hero_title',
		'hero_description',
		'learn_more_url',
		'browse_properties_url',
		'happy_customers',
		'properties_for_clients',
		'years_of_experience',
		'hero_badge',
		'hero_featured_image',
		'featured_1_title',
		'featured_1_image',
		'featured_1_url',
		'featured_2_title',
		'featured_2_image',
		'featured_2_url',
		'featured_3_title',
		'featured_3_image',
		'featured_3_url',
		'featured_4_title',
		'featured_4_image',
		'featured_4_url',
		'featured_properties_description',
		'featured_properties_url',
		'cta_title',
		'cta_description',
		'cta_url',
		'cta_background',
	);
	
	$home_page = get_page_by_path( 'home' );
	
	echo '<div style="padding: 20px; background: #f0f0f0; margin: 20px; font-family: monospace;">';
	echo '<h3>ACF Field Debug</h3>';
	echo '<p><strong>Home Page:</strong> ' . ( $home_page ? "Found (ID: {$home_page->ID})" : 'Not Found' ) . '</p>';
	echo '<table border="1" cellpadding="5" style="border-collapse: collapse; width: 100%;">';
	echo '<tr><th>Field Name</th><th>Value</th><th>Source</th></tr>';
	
	foreach ( $fields as $field_name ) {
		$value = estatein_get_home_field( $field_name, 'NOT SET' );
		$source = 'Unknown';
		
		if ( $home_page ) {
			$test_value = get_field( $field_name, $home_page->ID );
			if ( $test_value !== false && $test_value !== null && $test_value !== '' ) {
				$source = "Home Page (ID: {$home_page->ID})";
			}
		}
		
		$test_option = get_field( $field_name, 'option' );
		if ( $test_option !== false && $test_option !== null && $test_option !== '' ) {
			$source = 'ACF Options';
		}
		
		if ( $value === 'NOT SET' ) {
			$source = 'Not Found';
		}
		
		$display_value = is_array( $value ) ? print_r( $value, true ) : ( strlen( $value ) > 100 ? substr( $value, 0, 100 ) . '...' : $value );
		echo '<tr>';
		echo '<td><strong>' . esc_html( $field_name ) . '</strong></td>';
		echo '<td>' . esc_html( $display_value ) . '</td>';
		echo '<td>' . esc_html( $source ) . '</td>';
		echo '</tr>';
	}
	
	echo '</table>';
	echo '</div>';
}
add_action( 'wp_footer', 'estatein_debug_acf_fields' );

/**
 * Register Custom Post Type for Properties (if needed)
 */
function estatein_register_property_post_type() {
	$labels = array(
		'name'               => _x( 'Properties', 'post type general name', 'estatein' ),
		'singular_name'      => _x( 'Property', 'post type singular name', 'estatein' ),
		'menu_name'          => _x( 'Properties', 'admin menu', 'estatein' ),
		'add_new'            => _x( 'Add New', 'property', 'estatein' ),
		'add_new_item'       => __( 'Add New Property', 'estatein' ),
		'new_item'           => __( 'New Property', 'estatein' ),
		'edit_item'          => __( 'Edit Property', 'estatein' ),
		'view_item'          => __( 'View Property', 'estatein' ),
		'all_items'          => __( 'All Properties', 'estatein' ),
		'search_items'       => __( 'Search Properties', 'estatein' ),
		'not_found'          => __( 'No properties found.', 'estatein' ),
		'not_found_in_trash' => __( 'No properties found in Trash.', 'estatein' ),
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'property' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => null,
		'menu_icon'          => 'dashicons-building',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt', 'custom-fields' ),
		'show_in_rest'       => false, // Disable Gutenberg for Property post type
	);

	register_post_type( 'property', $args );
}
add_action( 'init', 'estatein_register_property_post_type' );

/**
 * Flush rewrite rules on theme activation
 */
function estatein_flush_rewrite_rules() {
	estatein_register_property_post_type();
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'estatein_flush_rewrite_rules' );

/**
 * Fallback menu if no menu is assigned
 */
function estatein_fallback_menu() {
	echo '<ul>';
	echo '<li><a href="' . esc_url( home_url( '/' ) ) . '">' . esc_html__( 'Home', 'estatein' ) . '</a></li>';
	echo '<li><a href="' . esc_url( get_post_type_archive_link( 'property' ) ) . '">' . esc_html__( 'Properties', 'estatein' ) . '</a></li>';
	echo '<li><a href="#about">' . esc_html__( 'About Us', 'estatein' ) . '</a></li>';
	echo '<li><a href="#services">' . esc_html__( 'Services', 'estatein' ) . '</a></li>';
	echo '</ul>';
}
