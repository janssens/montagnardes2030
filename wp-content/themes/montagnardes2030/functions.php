<?php
/**
 * Montagnardes 2030 — configuration du thème.
 *
 * @package Montagnardes2030
 * @license GPL-2.0-or-later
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
 * Bloc dynamique « fil d'Ariane » (breadcrumb).
 */
function montagnardes2030_register_breadcrumb_block() {
	register_block_type(
		'montagnardes2030/breadcrumb',
		array(
			'render_callback' => 'montagnardes2030_render_breadcrumb',
		)
	);
}
add_action( 'init', 'montagnardes2030_register_breadcrumb_block' );

/**
 * Rendu du fil d'Ariane (pages uniquement, hors page d'accueil).
 */
function montagnardes2030_render_breadcrumb() {
	if ( ! is_singular( 'page' ) ) {
		return '';
	}

	$post      = get_post();
	$ancestors = array_reverse( get_post_ancestors( $post ) );

	// Breadcrumb uniquement sur les pages de 2ème niveau (avec page parente).
	if ( empty( $ancestors ) ) {
		return '';
	}

	$items = array();

	foreach ( $ancestors as $ancestor_id ) {
		$items[] = '<a href="' . esc_url( get_permalink( $ancestor_id ) ) . '">' . esc_html( get_the_title( $ancestor_id ) ) . '</a>';
	}

	$items[] = '<span aria-current="page">' . esc_html( get_the_title() ) . '</span>';

	$list = '';
	foreach ( $items as $item ) {
		$list .= '<li class="montagnardes-breadcrumb__item">' . $item . '</li>';
	}

	return '<nav class="montagnardes-breadcrumb" aria-label="' . esc_attr__( 'Fil d’Ariane', 'montagnardes2030' ) . '"><ol class="montagnardes-breadcrumb__list">' . $list . '</ol></nav>';
}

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

	wp_enqueue_script(
		'montagnardes2030-header',
		get_stylesheet_directory_uri() . '/assets/js/header-sticky.js',
		array(),
		MONTAGNARDES2030_VERSION,
		true
	);

	wp_enqueue_script(
		'montagnardes2030-back-top',
		get_stylesheet_directory_uri() . '/assets/js/back-to-top.js',
		array(),
		MONTAGNARDES2030_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'montagnardes2030_assets' );