<?php
/**
 * Amtsblätter: eigener Inhaltstyp, Gebiete mit Anzeigenberatung und der Shortcode [anb_amtsblatt_finder].
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	register_post_type( 'anb_amtsblatt', array(
		'labels'       => array(
			'name'          => __( 'Amtsblätter', 'anb-reiff' ),
			'singular_name' => __( 'Amtsblatt', 'anb-reiff' ),
			'add_new_item'  => __( 'Neues Amtsblatt', 'anb-reiff' ),
			'edit_item'     => __( 'Amtsblatt bearbeiten', 'anb-reiff' ),
		),
		'public'       => false,
		'show_ui'      => true,
		'menu_icon'    => 'dashicons-media-document',
		'supports'     => array( 'title' ),
		'show_in_rest' => false,
	) );
	foreach ( array( 'anb_tag', 'anb_gebiet', 'anb_epaper' ) as $key ) {
		register_post_meta( 'anb_amtsblatt', $key, array( 'type' => 'string', 'single' => true, 'sanitize_callback' => 'sanitize_text_field' ) );
	}
} );

/** Startdaten aus data/amtsblaetter.json. */
function anb_startdaten(): array {
	$json = file_get_contents( get_theme_file_path( 'data/amtsblaetter.json' ) );
	return json_decode( (string) $json, true ) ?: array();
}

/** Gebiete mit Anzeigenberatung (Option, beim ersten Aufruf aus den Startdaten gefüllt). */
function anb_gebiete(): array {
	$gebiete = get_option( 'anb_gebiete' );
	if ( ! is_array( $gebiete ) || ! $gebiete ) {
		$gebiete = anb_startdaten()['gebiete'] ?? array();
		update_option( 'anb_gebiete', $gebiete );
	}
	return $gebiete;
}

/** Beim Aktivieren des Themes: Amtsblätter einmalig anlegen, wenn noch keine existieren. */
add_action( 'after_switch_theme', 'anb_importiere_amtsblaetter' );
function anb_importiere_amtsblaetter(): void {
	if ( get_posts( array( 'post_type' => 'anb_amtsblatt', 'numberposts' => 1, 'post_status' => 'any', 'fields' => 'ids' ) ) ) {
		return;
	}
	anb_gebiete();
	foreach ( anb_startdaten()['orte'] ?? array() as $ort ) {
		wp_insert_post( array(
			'post_type'   => 'anb_amtsblatt',
			'post_status' => 'publish',
			'post_title'  => $ort['name'],
			'meta_input'  => array( 'anb_tag' => $ort['tag'], 'anb_gebiet' => $ort['gebiet'] ),
		) );
	}
}

/* Eingabefelder im Amtsblatt-Formular. */
add_action( 'add_meta_boxes_anb_amtsblatt', function () {
	add_meta_box( 'anb_amtsblatt_daten', __( 'Angaben', 'anb-reiff' ), function ( $post ) {
		wp_nonce_field( 'anb_amtsblatt', 'anb_amtsblatt_nonce' );
		$tag    = get_post_meta( $post->ID, 'anb_tag', true );
		$gebiet = get_post_meta( $post->ID, 'anb_gebiet', true );
		$epaper = get_post_meta( $post->ID, 'anb_epaper', true );
		echo '<p><label>' . esc_html__( 'Erscheint', 'anb-reiff' ) . '<br><select name="anb_tag">';
		foreach ( array( 'donnerstags', 'freitags' ) as $t ) {
			printf( '<option value="%1$s"%2$s>%1$s</option>', esc_attr( $t ), selected( $tag, $t, false ) );
		}
		echo '</select></label></p><p><label>' . esc_html__( 'Gebiet / Anzeigenberatung', 'anb-reiff' ) . '<br><select name="anb_gebiet">';
		foreach ( anb_gebiete() as $key => $g ) {
			printf( '<option value="%s"%s>%s (%s)</option>', esc_attr( $key ), selected( $gebiet, $key, false ), esc_html( $g['name'] ), esc_html( $g['berater'] ) );
		}
		echo '</select></label></p><p><label>' . esc_html__( 'E-Paper-Link (leer = allgemeiner Link)', 'anb-reiff' ) . '<br>';
		printf( '<input type="url" class="widefat" name="anb_epaper" value="%s"></label></p>', esc_attr( $epaper ) );
	}, 'anb_amtsblatt', 'normal' );
} );

add_action( 'save_post_anb_amtsblatt', function ( $post_id ) {
	if ( ! isset( $_POST['anb_amtsblatt_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['anb_amtsblatt_nonce'] ), 'anb_amtsblatt' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, 'anb_tag', sanitize_text_field( wp_unslash( $_POST['anb_tag'] ?? '' ) ) );
	update_post_meta( $post_id, 'anb_gebiet', sanitize_key( wp_unslash( $_POST['anb_gebiet'] ?? '' ) ) );
	update_post_meta( $post_id, 'anb_epaper', esc_url_raw( wp_unslash( $_POST['anb_epaper'] ?? '' ) ) );
} );

/* Seite "Anzeigenberatung" unter Amtsblätter: Namen und Telefonnummern je Gebiet pflegen. */
add_action( 'admin_menu', function () {
	add_submenu_page( 'edit.php?post_type=anb_amtsblatt', __( 'Anzeigenberatung', 'anb-reiff' ), __( 'Anzeigenberatung', 'anb-reiff' ), 'manage_options', 'anb-gebiete', 'anb_gebiete_seite' );
} );

function anb_gebiete_seite(): void {
	$gebiete = anb_gebiete();
	if ( isset( $_POST['anb_gebiete_nonce'] ) && wp_verify_nonce( sanitize_key( $_POST['anb_gebiete_nonce'] ), 'anb_gebiete' ) && current_user_can( 'manage_options' ) ) {
		$neu = wp_unslash( $_POST['gebiete'] ?? array() );
		foreach ( $gebiete as $key => $g ) {
			foreach ( array( 'name', 'berater', 'telefon' ) as $f ) {
				$gebiete[ $key ][ $f ] = sanitize_text_field( $neu[ $key ][ $f ] ?? $g[ $f ] );
			}
		}
		update_option( 'anb_gebiete', $gebiete );
		echo '<div class="notice notice-success"><p>' . esc_html__( 'Gespeichert.', 'anb-reiff' ) . '</p></div>';
	}
	echo '<div class="wrap"><h1>' . esc_html__( 'Anzeigenberatung je Gebiet', 'anb-reiff' ) . '</h1><form method="post">';
	wp_nonce_field( 'anb_gebiete', 'anb_gebiete_nonce' );
	echo '<table class="widefat striped"><thead><tr><th>Gebiet</th><th>Berater/-in</th><th>Telefon</th></tr></thead><tbody>';
	foreach ( $gebiete as $key => $g ) {
		echo '<tr>';
		foreach ( array( 'name', 'berater', 'telefon' ) as $f ) {
			printf( '<td><input type="text" class="regular-text" name="gebiete[%s][%s]" value="%s"></td>', esc_attr( $key ), esc_attr( $f ), esc_attr( $g[ $f ] ) );
		}
		echo '</tr>';
	}
	echo '</tbody></table>';
	submit_button();
	echo '</form></div>';
}

/** Daten für den Finder: alle veröffentlichten Amtsblätter, alphabetisch. */
function anb_finder_daten(): array {
	$orte = array();
	foreach ( get_posts( array( 'post_type' => 'anb_amtsblatt', 'numberposts' => -1, 'orderby' => 'title', 'order' => 'ASC' ) ) as $p ) {
		$orte[] = array(
			'name'   => get_the_title( $p ),
			'tag'    => get_post_meta( $p->ID, 'anb_tag', true ),
			'gebiet' => get_post_meta( $p->ID, 'anb_gebiet', true ),
			'epaper' => get_post_meta( $p->ID, 'anb_epaper', true ),
		);
	}
	return array( 'epaper' => anb_startdaten()['epaper'] ?? '', 'gebiete' => anb_gebiete(), 'orte' => $orte );
}

/**
 * [anb_amtsblatt_finder abo="/leserservice/" anzeige="/privatanzeigen/"]
 */
add_shortcode( 'anb_amtsblatt_finder', function ( $atts ) {
	$a     = shortcode_atts( array( 'abo' => '/bestellung/', 'anzeige' => '/privatanzeigen/' ), $atts );
	$daten = anb_finder_daten();
	if ( ! $daten['orte'] ) {
		return '';
	}
	wp_enqueue_script( 'anb-finder', get_theme_file_uri( 'assets/js/finder.js' ), array(), ANB_THEME_VERSION, array( 'in_footer' => true ) );
	$id = wp_unique_id( 'anb-ort-' );
	ob_start();
	?>
	<div class="anb-finder anb-card" data-anb-finder>
		<div class="anb-finder__wahl">
			<h2><?php esc_html_e( 'Mein Amtsblatt finden', 'anb-reiff' ); ?></h2>
			<p><?php echo esc_html( sprintf( __( 'Alle %d Amtsblätter auf einen Blick: Erscheinungstag, E-Paper, Abo und Ihre Anzeigenberatung.', 'anb-reiff' ), count( $daten['orte'] ) ) ); ?></p>
			<label for="<?php echo esc_attr( $id ); ?>"><strong><?php esc_html_e( 'Ihr Ort', 'anb-reiff' ); ?></strong></label>
			<select id="<?php echo esc_attr( $id ); ?>">
				<?php foreach ( $daten['orte'] as $i => $o ) : ?>
					<option value="<?php echo esc_attr( $i ); ?>"><?php echo esc_html( $o['name'] ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<div class="anb-finder__ergebnis anb-card anb-card--klein" data-anb-ergebnis aria-live="polite">
			<p class="anb-finder__name" data-feld="name"></p>
			<dl>
				<div><dt><?php esc_html_e( 'Erscheint', 'anb-reiff' ); ?></dt><dd data-feld="tag"></dd></div>
				<div><dt><?php esc_html_e( 'Gebiet', 'anb-reiff' ); ?></dt><dd data-feld="gebiet"></dd></div>
				<div><dt><?php esc_html_e( 'Anzeigenberatung', 'anb-reiff' ); ?></dt><dd data-feld="berater"></dd></div>
				<div><dt><?php esc_html_e( 'Telefon', 'anb-reiff' ); ?></dt><dd><a data-link="telefon" data-feld="telefon" href="#"></a></dd></div>
			</dl>
			<div class="anb-finder__aktionen">
				<a data-link="epaper" href="<?php echo esc_url( $daten['epaper'] ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'E-Paper lesen', 'anb-reiff' ); ?></a>
				<a href="<?php echo esc_url( home_url( $a['abo'] ) ); ?>"><?php esc_html_e( 'Abonnieren', 'anb-reiff' ); ?></a>
				<a href="<?php echo esc_url( home_url( $a['anzeige'] ) ); ?>"><?php esc_html_e( 'Anzeige aufgeben', 'anb-reiff' ); ?></a>
			</div>
		</div>
		<script type="application/json"><?php echo wp_json_encode( $daten, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE ); ?></script>
	</div>
	<?php
	return (string) ob_get_clean();
} );
