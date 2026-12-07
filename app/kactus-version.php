<?php
/**
 * Plugin Name: Kactus - version du site
 * Description: Affiche la version de l'image (KACTUS_VERSION) en bas de page et dans l'en-tête HTTP X-Kactus-Version.
 */

// La version vient de l'image (ENV KACTUS_VERSION dans le Dockerfile).
$kactus_version = getenv('KACTUS_VERSION') ?: 'inconnue';

// En-tête HTTP : vérifiable sans navigateur, avec curl -I.
add_action('send_headers', function () use ($kactus_version) {
    header('X-Kactus-Version: ' . $kactus_version);
});

// Pied de page visible sur le site.
add_action('wp_footer', function () use ($kactus_version) {
    echo '<p style="text-align:center;font-size:12px;opacity:.7">Kactus — version '
        . esc_html($kactus_version) . '</p>';
});
