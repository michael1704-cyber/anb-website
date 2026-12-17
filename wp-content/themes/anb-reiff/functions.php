<?php
/**
 * ANB Reiff Theme: Grundfunktionen.
 */

defined( 'ABSPATH' ) || exit;

define( 'ANB_THEME_VERSION', '0.1.0' );

require_once __DIR__ . '/inc/amtsblaetter.php';
require_once __DIR__ . '/inc/einrichtung.php';

add_action( 'after_setup_theme', function () {
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/theme.css' );
	remove_theme_support( 'core-block-patterns' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'anb-theme', get_theme_file_uri( 'assets/css/theme.css' ), array(), ANB_THEME_VERSION );
} );

add_action( 'init', function () {
	register_block_pattern_category( 'anb', array( 'label' => __( 'ANB Bausteine', 'anb-reiff' ) ) );
	register_block_pattern_category( 'anb-seiten', array( 'label' => __( 'ANB Seiten', 'anb-reiff' ) ) );
} );

/**
 * Gibt ein Icon als Inline-SVG zurück (für Muster und Shortcodes).
 */
function anb_icon( string $name ): string {
	$pfade = array(
		'rathaus'   => 'M3 21h18M5 21V10M19 21V10M9 21v-7M15 21v-7M2 10l10-6 10 6z',
		'megafon'   => 'M3 11l15-6v14L3 13zM7 13v5a2 2 0 0 0 4 0v-4',
		'gruppe'    => 'M8 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM16 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6zM2 20c0-3 3-5 6-5s6 2 6 5M14 15c3 0 8 1 8 5',
		'person'    => 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM4 21c0-4 4-6 8-6s8 2 8 6',
		'zeitung'   => 'M4 4h12v16H6a2 2 0 0 1-2-2zM16 8h4v10a2 2 0 0 1-2 2M7 8h6M7 12h6M7 16h4',
		'handy'     => 'M8 2h8a2 2 0 0 1 2 2v16a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2zM11 18h2',
		'ki'        => 'M12 3l1.8 4.2L18 9l-4.2 1.8L12 15l-1.8-4.2L6 9l4.2-1.8zM5 17l.9 2.1L8 20l-2.1.9L5 23l-.9-2.1L2 20l2.1-.9zM18 15l.9 2.1 2.1.9-2.1.9L18 21l-.9-2.1L15 18l2.1-.9z',
		'bildschirm'=> 'M3 5h18v12H3zM8 21h8M12 17v4',
	);
	$d = $pfade[ $name ] ?? $pfade['zeitung'];
	return '<svg aria-hidden="true" viewBox="0 0 24 24"><path d="' . esc_attr( $d ) . '"/></svg>';
}

/**
 * [anb_icon name="rathaus" gross="1"]: Icon im blauen Kreis, nutzbar in Mustern.
 */
add_shortcode( 'anb_icon', function ( $atts ) {
	$a = shortcode_atts( array( 'name' => 'zeitung', 'gross' => '' ), $atts );
	$klasse = 'anb-icon' . ( $a['gross'] ? ' anb-icon--gross' : '' );
	return '<span class="' . esc_attr( $klasse ) . '">' . anb_icon( $a['name'] ) . '</span>';
} );

/**
 * [anb_suche]: Suchfeld "Wie können wir Ihnen helfen?" (WordPress-Suche).
 */
add_shortcode( 'anb_suche', function () {
	$id = wp_unique_id( 'anb-suche-' );
	return '<form role="search" method="get" class="anb-suche" action="' . esc_url( home_url( '/' ) ) . '">'
		. '<label for="' . esc_attr( $id ) . '" class="screen-reader-text">' . esc_html__( 'Wie können wir Ihnen helfen?', 'anb-reiff' ) . '</label>'
		. '<input id="' . esc_attr( $id ) . '" type="search" name="s" placeholder="' . esc_attr__( 'Wie können wir Ihnen helfen?', 'anb-reiff' ) . '">'
		. '<button type="submit">' . esc_html__( 'Suchen', 'anb-reiff' ) . '</button></form>';
} );
