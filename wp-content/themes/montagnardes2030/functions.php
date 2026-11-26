<?php
/**
 * Montagnardes 2030 — configuration du thème.
 *
 * @package Montagnardes2030
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MONTAGNARDES2030_VERSION', wp_get_theme()->get( 'Version' ) ?: '1.0.0' );

/**
 * Configuration du thème.
 */
function montagnardes2030_setup() {
	load_theme_textdomain( 'montagnardes2030', get_stylesheet_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Menu principal', 'montagnardes2030' ),
			'footer'  => __( 'Menu pied de page', 'montagnardes2030' ),
		)
	);
}
add_action( 'after_setup_theme', 'montagnardes2030_setup' );

/**
 * Enqueue des assets du thème.
 */
function montagnardes2030_assets() {
	/*
	 * Feuille de style du thème parent (Twenty Twenty-Four). Elle est quasi
	 * vide : les styles du parent proviennent de son theme.json, chargé
	 * automatiquement via les « global styles ». On l'enqueue quand même
	 * comme dépendance pour respecter la bonne pratique des thèmes enfants.
	 */
	wp_enqueue_style(
		'montagnardes2030-parent-style',
		get_parent_theme_file_uri( 'style.css' ),
		array(),
		wp_get_theme( get_template() )->get( 'Version' )
	);

	wp_enqueue_style(
		'montagnardes2030-style',
		get_stylesheet_uri(),
		array( 'montagnardes2030-parent-style' ),
		MONTAGNARDES2030_VERSION
	);
}
add_action( 'wp_enqueue_scripts', 'montagnardes2030_assets' );