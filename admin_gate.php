<?php
// Link segreto del pannello, comune a Lito e Traccia (fonte: danittm/fiatone-comune/admin_gate.php).
// Copia identica in public/_admin_gate.php dei siti con pannello: non modificarla lì.
//
// Con la chiave impostata (secret ADMIN_KEY, scritta dal deploy nella configurazione privata) le pagine e le API
// del pannello rispondono «404 Not Found» a chi non ha il cookie del pannello. Il cookie si ottiene aprendo una volta
// per dispositivo il link …/admin/?chiave=<ADMIN_KEY>: dura un anno, la chiave sparisce subito dalla barra degli
// indirizzi e il cookie non vale più se la chiave cambia. Senza chiave il pannello resta come prima (solo password).

const ADMIN_GATE_COOKIE = 'admin_chiave';
const ADMIN_GATE_DAYS = 365;

/** Valore del cookie: deriva dalla chiave ma non la contiene. */
function admin_gate_token(string $key): string {
    return hash_hmac('sha256', 'fiatone-admin-gate-v1', $key);
}

/** Radice del sito (/lito/, /traccia/ o / in locale): pannello e API stanno un livello sotto. */
function admin_gate_path(array $server): string {
    $dir = str_replace('\\', '/', dirname(dirname((string) ($server['SCRIPT_NAME'] ?? '/x/x'))));
    return rtrim($dir, '/') . '/';
}

function admin_gate_ok(string $key, array $cookies): bool {
    if ($key === '') return true;
    $value = $cookies[ADMIN_GATE_COOKIE] ?? '';
    return is_string($value) && hash_equals(admin_gate_token($key), $value);
}

/** La stessa risposta di un indirizzo che non esiste. */
function admin_not_found(): void {
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex, nofollow');
    echo "<html>\r\n<head><title>404 Not Found</title></head>\r\n<body>\r\n<center><h1>404 Not Found</h1></center>\r\n<hr><center>nginx</center>\r\n</body>\r\n</html>\r\n";
    exit;
}

/** API e file del pannello: senza cookie valido rispondono 404. */
function admin_gate_api(string $key): void {
    if (!admin_gate_ok($key, $_COOKIE)) admin_not_found();
}

/** Pagina del pannello: accetta il link con la chiave, salva il cookie e ricarica la pagina senza chiave. */
function admin_gate_page(string $key, bool $secure): void {
    if ($key === '') return;
    $given = $_GET['chiave'] ?? null;
    if ($given !== null) {
        // la chiave si accetta solo su https, mai in chiaro
        if (!$secure || !is_string($given) || !hash_equals($key, $given)) admin_not_found();
        setcookie(ADMIN_GATE_COOKIE, admin_gate_token($key), [
            'expires' => time() + ADMIN_GATE_DAYS * 86400,
            'path' => admin_gate_path($_SERVER),
            'secure' => $secure,
            'httponly' => true,
            // Lax: il cookie viaggia anche aprendo i link «Apri l'ordine» dalle email
            'samesite' => 'Lax',
        ]);
        header('Referrer-Policy: no-referrer');
        header('Cache-Control: no-store');
        header('Location: ' . strtok((string) ($_SERVER['REQUEST_URI'] ?? '/'), '?'), true, 303);
        exit;
    }
    admin_gate_api($key);
}
