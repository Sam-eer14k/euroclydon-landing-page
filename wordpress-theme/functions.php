<?php
/**
 * Euroclydon Industries theme functions.
 *
 * @package euroclydon
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! defined( 'EUROCLYDON_VERSION' ) ) {
	define( 'EUROCLYDON_VERSION', '1.0.0' );
}

/**
 * Theme supports and menus.
 */
function euroclydon_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 76,
			'width'       => 240,
			'flex-width'  => true,
			'flex-height' => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'euroclydon' ),
			'footer'  => __( 'Footer Menu', 'euroclydon' ),
		)
	);
}
add_action( 'after_setup_theme', 'euroclydon_setup' );

/**
 * Enqueue Google Fonts, theme stylesheet and front-end script.
 */
function euroclydon_assets() {
	// Preconnect + font pairing: Sora (display), Inter (body), Space Grotesk (utility).
	wp_enqueue_style(
		'euroclydon-fonts',
		'https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500;600&family=Space+Grotesk:wght@400;500;600&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'euroclydon-style', get_stylesheet_uri(), array( 'euroclydon-fonts' ), EUROCLYDON_VERSION );

	wp_enqueue_script( 'euroclydon-main', get_template_directory_uri() . '/assets/main.js', array(), EUROCLYDON_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'euroclydon_assets' );

/**
 * Add resource hints for the Google Fonts host.
 */
function euroclydon_resource_hints( $hints, $relation ) {
	if ( 'preconnect' === $relation ) {
		$hints[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
		$hints[] = 'https://fonts.googleapis.com';
	}
	return $hints;
}
add_filter( 'wp_resource_hints', 'euroclydon_resource_hints', 10, 2 );

/**
 * Output the favicon (generated from the brand globe mark) in the document head.
 */
function euroclydon_favicon() {
	$icon = get_template_directory_uri() . '/assets/favicon.png';
	echo '<link rel="icon" type="image/png" href="' . esc_url( $icon ) . '" />' . "\n";
	echo '<link rel="apple-touch-icon" href="' . esc_url( $icon ) . '" />' . "\n";
}
add_action( 'wp_head', 'euroclydon_favicon' );

/**
 * Helper to print a theme asset URL inside templates.
 *
 * @param string $path Relative path under /assets.
 * @return string
 */
function euroclydon_asset( $path ) {
	return esc_url( get_template_directory_uri() . '/assets/' . ltrim( $path, '/' ) );
}
