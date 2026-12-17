<?php
/**
 * Title: Kopfbereich
 * Slug: anb-reiff/header
 * Categories: header
 * Inserter: no
 */
?>
<!-- wp:group {"tagName": "header", "className": "anb-header", "layout": {"type": "constrained", "contentSize": "1200px"}} -->
<header class="wp-block-group anb-header"><!-- wp:group {"layout": {"type": "flex", "flexWrap": "wrap", "justifyContent": "space-between"}} -->
<div class="wp-block-group"><!-- wp:html -->
<a class="anb-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo-reiff-anb.jpg' ) ); ?>" alt="reiff anb. – Startseite" width="214" height="58"></a>
<!-- /wp:html -->
<!-- wp:navigation {"overlayMenu":"mobile","layout":{"type":"flex","justifyContent":"center"}} -->
<!-- wp:navigation-link {"label":"Kommunen","url":"/kommunen/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Unternehmen","url":"/unternehmen/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Vereine","url":"/vereine/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Privatpersonen","url":"/privatpersonen/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"BadenOnline","url":"/badenonline/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Über uns","url":"/ueber-uns/","kind":"custom"} /-->
<!-- /wp:navigation -->
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/privatanzeigen/">Anzeige aufgeben</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</header>
<!-- /wp:group -->
