<?php
/**
 * Einrichtung: legt die neuen Seiten einmalig aus den Mustern an und leitet alte Adressen um.
 * Bestehende Seiten werden nie überschrieben.
 */

defined( 'ABSPATH' ) || exit;

function anb_neue_seiten(): array {
	return array(
		'startseite-neu' => array( 'Startseite', 'seite-start', 'front-page' ),
		'kommunen'       => array( 'Kommunen', 'seite-kommunen', 'page-zielgruppe' ),
		'unternehmen'    => array( 'Unternehmen', 'seite-unternehmen', 'page-zielgruppe' ),
		'vereine'        => array( 'Vereine', 'seite-vereine', 'page-zielgruppe' ),
		'privatpersonen' => array( 'Privatpersonen', 'seite-privatpersonen', 'page-zielgruppe' ),
		'badenonline'    => array( 'BadenOnline', 'seite-badenonline', 'page-zielgruppe' ),
	);
}

/** Inhalt eines Musters als bearbeitbare Blöcke (verschachtelte Muster werden aufgelöst). */
function anb_muster_inhalt( string $slug ): string {
	$muster = WP_Block_Patterns_Registry::get_instance()->get_registered( 'anb-reiff/' . $slug );
	$inhalt = $muster['content'] ?? '';
	return (string) preg_replace_callback(
		'/<!-- wp:pattern \{"slug":"anb-reiff\/([a-z0-9-]+)"\} \/-->/',
		fn( $m ) => anb_muster_inhalt( $m[1] ),
		$inhalt
	);
}

add_action( 'admin_init', function () {
	if ( get_option( 'anb_seiten_angelegt' ) || ! current_user_can( 'publish_pages' ) ) {
		return;
	}
	foreach ( anb_neue_seiten() as $slug => list( $titel, $muster, $vorlage ) ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		wp_insert_post( array(
			'post_type'     => 'page',
			'post_status'   => 'draft',
			'post_name'     => $slug,
			'post_title'    => $titel,
			'post_content'  => anb_muster_inhalt( $muster ),
			'page_template' => 'front-page' === $vorlage ? '' : $vorlage,
		) );
	}
	update_option( 'anb_seiten_angelegt', 1 );
} );

/** Alte Adressen der bisherigen Website auf die neuen Seiten umleiten (nur wenn es die alte Seite nicht mehr gibt). */
add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$alt  = trim( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' );
	$ziel = array(
		'gewerbliche-kunden' => '/unternehmen/',
		'der-anb-verlag'     => '/ueber-uns/',
	)[ $alt ] ?? null;
	if ( $ziel ) {
		wp_safe_redirect( home_url( $ziel ), 301 );
		exit;
	}
} );
