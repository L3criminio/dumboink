<?php
/**
 * Fonctions du thème DUMBOINK.
 *
 * @package dumboink
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Fonctionnalités WordPress activées pour le thème.
 */
function dumboink_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
}
add_action( 'after_setup_theme', 'dumboink_setup' );

/**
 * Feuille de style principale.
 */
function dumboink_assets(): void {
	$theme = wp_get_theme();
	wp_enqueue_style( 'dumboink', get_stylesheet_uri(), array(), $theme->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'dumboink_assets' );
