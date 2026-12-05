<?php
/**
 * PAK IGNITERS Theme Functions & Definitions
 *
 * @package PakIgniters
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PAK_IGNITERS_VERSION', '2.0.0' );

/**
 * Set up theme defaults and register WordPress features.
 */
function pak_igniters_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Header Menu', 'pak-igniters' ),
			'footer'  => __( 'Footer Quick Links', 'pak-igniters' ),
		)
	);
}
add_action( 'after_setup_theme', 'pak_igniters_setup' );

/**
 * Enqueue Google Fonts, core stylesheets, and interactive scripts.
 */
function pak_igniters_enqueue_assets() {
	$theme_uri = get_template_directory_uri();

	wp_enqueue_style(
		'pak-igniters-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800;900&family=Noto+Nastaliq+Urdu:wght@400;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'pak-igniters-style',
		$theme_uri . '/assets/css/style.css',
		array( 'pak-igniters-fonts' ),
		PAK_IGNITERS_VERSION
	);

	// WordPress admin bar offset fix when logged in.
	if ( is_admin_bar_showing() ) {
		wp_add_inline_style(
			'pak-igniters-style',
			'.site-header { top: 32px; } @media (max-width: 782px) { .site-header { top: 46px; } }'
		);
	}

	wp_enqueue_script(
		'pak-igniters-content-data',
		$theme_uri . '/assets/js/content-data.js',
		array(),
		PAK_IGNITERS_VERSION,
		true
	);

	wp_enqueue_script(
		'pak-igniters-chatbot',
		$theme_uri . '/assets/js/chatbot.js',
		array(),
		PAK_IGNITERS_VERSION,
		true
	);

	wp_enqueue_script(
		'pak-igniters-app',
		$theme_uri . '/assets/js/app.js',
		array( 'pak-igniters-content-data' ),
		PAK_IGNITERS_VERSION,
		true
	);

	wp_localize_script(
		'pak-igniters-app',
		'PAK_IGNITERS_WP',
		array(
			'homeUrl'   => home_url( '/' ),
			'themeUri'  => $theme_uri,
			'ajaxUrl'   => admin_url( 'admin-ajax.php' ),
			'nonce'     => wp_create_nonce( 'pak_igniters_nonce' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'pak_igniters_enqueue_assets' );

/**
 * Helper to return clean page URLs whether using WordPress pages or slugs.
 */
function pak_igniters_page_url( $slug ) {
	if ( empty( $slug ) || 'home' === $slug ) {
		return home_url( '/' );
	}
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Automatically provision core pages and set static front page on theme activation.
 */
function pak_igniters_activate_theme() {
	$pages = array(
		'home'        => array( 'title' => 'Home', 'template' => '' ),
		'about'       => array( 'title' => 'About Us', 'template' => 'page-about.php' ),
		'departments' => array( 'title' => 'Our Departments', 'template' => 'page-departments.php' ),
		'courses'     => array( 'title' => 'Programs & Courses', 'template' => 'page-courses.php' ),
		'services'    => array( 'title' => 'Services', 'template' => 'page-services.php' ),
		'products'    => array( 'title' => 'Digital Products', 'template' => 'page-products.php' ),
		'contact'     => array( 'title' => 'Contact Us', 'template' => 'page-contact.php' ),
		'privacy'     => array( 'title' => 'Privacy Policy', 'template' => 'page-privacy.php' ),
	);

	$home_id = 0;

	foreach ( $pages as $slug => $data ) {
		$existing = get_page_by_path( $slug );
		if ( ! $existing ) {
			$page_id = wp_insert_post(
				array(
					'post_title'   => $data['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
		} else {
			$page_id = $existing->ID;
		}

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			if ( ! empty( $data['template'] ) ) {
				update_post_meta( $page_id, '_wp_page_template', $data['template'] );
			}
			if ( 'home' === $slug ) {
				$home_id = $page_id;
			}
		}
	}

	if ( $home_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'pak_igniters_activate_theme' );

/**
 * Fallback template routing by slug in case pages haven't been assigned templates manually.
 */
function pak_igniters_template_fallback( $template ) {
	if ( is_page() ) {
		$slug_map = array(
			'about'       => 'page-about.php',
			'departments' => 'page-departments.php',
			'divisions'   => 'page-departments.php',
			'courses'     => 'page-courses.php',
			'programs'    => 'page-courses.php',
			'services'    => 'page-services.php',
			'products'    => 'page-products.php',
			'contact'     => 'page-contact.php',
			'privacy'     => 'page-privacy.php',
		);

		$post = get_queried_object();
		if ( $post && isset( $slug_map[ $post->post_name ] ) ) {
			$custom = locate_template( $slug_map[ $post->post_name ] );
			if ( $custom ) {
				return $custom;
			}
		}
	}
	return $template;
}
add_filter( 'template_include', 'pak_igniters_template_fallback' );

/**
 * Handle inquiry submissions natively in WordPress via AJAX (in addition to FormSubmit).
 */
function pak_igniters_handle_wp_inquiry() {
	check_ajax_referer( 'pak_igniters_nonce', 'nonce' );

	$name    = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );
	$email   = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
	$phone   = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
	$service = sanitize_text_field( wp_unslash( $_POST['service'] ?? 'General Inquiry' ) );
	$type    = sanitize_text_field( wp_unslash( $_POST['enquiry_type'] ?? 'business' ) );
	$message = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

	if ( empty( $name ) || ! is_email( $email ) || empty( $message ) ) {
		wp_send_json_error( array( 'message' => 'Please provide valid name, email, and message.' ), 400 );
	}

	$to      = 'info.pakigniters@gmail.com';
	$subject = sprintf( '[%s] PAK IGNITERS Inquiry: %s (%s)', strtoupper( $type ), $service, $name );
	$body    = "Inquiry Type: {$type}\nName: {$name}\nEmail: {$email}\nPhone/WhatsApp: {$phone}\nService/Topic: {$service}\n\nMessage:\n{$message}\n";
	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		"Reply-To: {$name} <{$email}>",
	);

	wp_mail( $to, $subject, $body, $headers );
	wp_send_json_success( array( 'message' => 'Inquiry received and forwarded to PAK IGNITERS desk.' ) );
}
add_action( 'wp_ajax_pak_igniters_inquiry', 'pak_igniters_handle_wp_inquiry' );
add_action( 'wp_ajax_nopriv_pak_igniters_inquiry', 'pak_igniters_handle_wp_inquiry' );
