<?php
// Header di sicurezza comuni a fiatone.it, Lito e Traccia (fonte: danittm/fiatone-comune/headers.php).
// Copia identica in public/_headers.php di ogni sito: non modificarla lì. Un sito può sovrascrivere un header
// dopo l'inclusione (es. Referrer-Policy: no-referrer nella pagina ordine di Lito).
if (!headers_sent()) {
    if (($_SERVER['HTTPS'] ?? '') === 'on' || (int) ($_SERVER['SERVER_PORT'] ?? 0) === 443) {
        header('Strict-Transport-Security: max-age=31536000');
    }
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; object-src 'none'; upgrade-insecure-requests");
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(self "https://www.paypal.com")');
}
