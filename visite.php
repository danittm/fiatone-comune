<?php
// Contatore visite senza cookie (fonte: danittm/fiatone-comune/visite.php), dal 16/12/2026.
// Copia identica in public/_visite.php dei siti con pannello (Lito, Traccia): non modificarla lì.
// fiatone.it non ha un pannello: manda le sue visite all'API di Traccia (site=fiatone), che le tiene in una cartella a parte.
// Si salvano solo i totali del giorno: pagine viste, visitatori diversi, pagine, provenienze (sito di arrivo o ?ref=).
// Il visitatore si riconosce solo per la giornata: impronta di indirizzo IP + browser con un sale casuale del giorno,
// in un file cancellato il giorno dopo insieme al sale. Nessun cookie, nessun dato sul dispositivo, IP mai salvato.
declare(strict_types=1);

const VISITE_ROBOT = '/bot|crawl|spider|slurp|preview|facebookexternalhit|whatsapp|telegram|headless|lighthouse|pingdom|uptime|monitor|curl|wget|python|go-http|java\/|okhttp|axios|node-fetch|php\//i';

function visite_ora(?int $t = null): DateTimeImmutable {
    return (new DateTimeImmutable('@' . ($t ?? time())))->setTimezone(new DateTimeZone('Europe/Rome'));
}

/** Indirizzo del visitatore; dietro un proxy interno vale l'ultimo X-Forwarded-For (gli altri li scrive chiunque). */
function visite_ip(array $srv): string {
    $ip = (string) ($srv['REMOTE_ADDR'] ?? '');
    if (preg_match('/^(10\.|127\.|192\.168\.|172\.(1[6-9]|2\d|3[01])\.|::1$|f[cd][0-9a-f]{2}:)/i', $ip) && !empty($srv['HTTP_X_FORWARDED_FOR'])) {
        $list = explode(',', (string) $srv['HTTP_X_FORWARDED_FOR']); $last = trim((string) end($list));
        if (filter_var($last, FILTER_VALIDATE_IP)) return $last;
    }
    return $ip;
}

/** Provenienza pulita: dominio senza www./l./m. oppure codice ?ref= (lettere, cifre, punto, trattino, trattino basso). */
function visite_fonte($v): string {
    $v = strtolower(is_string($v) ? trim($v) : '');
    $v = (string) preg_replace('/^(www|l|lm|m|mobile)\./', '', $v);
    return preg_match('/^[a-z0-9][a-z0-9._-]{0,39}$/D', $v) ? $v : '';
}

/** Registra una visita nella cartella $dir (già esistente, fuori dal sito pubblico). False se scartata. */
function visite_registra(string $dir, array $pagine, array $srv, array $b, ?int $t = null): bool {
    $page = is_string($b['p'] ?? null) ? $b['p'] : '';
    if (!in_array($page, $pagine, true)) return false;
    $ua = (string) ($srv['HTTP_USER_AGENT'] ?? '');
    if ($ua === '' || preg_match(VISITE_ROBOT, $ua)) return false;
    $src = visite_fonte($b['s'] ?? '') ?: 'diretto';
    $now = visite_ora($t); $day = $now->format('Y-m-d');
    $lock = fopen("$dir/.lock", 'c');
    if (!$lock || !flock($lock, LOCK_EX)) throw new RuntimeException('Contatore non scrivibile');
    try {
        // impronte del giorno: quelle dei giorni precedenti (con il loro sale) si cancellano subito
        foreach (glob("$dir/seen-*.json") ?: [] as $f) if (!str_ends_with($f, "-$day.json")) @unlink($f);
        $sf = "$dir/seen-$day.json";
        $seen = is_file($sf) ? json_decode((string) file_get_contents($sf), true) : null;
        if (!is_array($seen) || !isset($seen['salt'], $seen['h'])) $seen = ['salt' => bin2hex(random_bytes(16)), 'h' => []];
        $id = substr(hash_hmac('sha256', visite_ip($srv) . '|' . $ua, $seen['salt']), 0, 16);
        $new = !isset($seen['h'][$id]);
        if ($new && count($seen['h']) < 50000) { $seen['h'][$id] = 1; file_put_contents($sf, json_encode($seen)); }

        $mf = "$dir/" . $now->format('Y-m') . '.json';
        $m = is_file($mf) ? json_decode((string) file_get_contents($mf), true) : null;
        if (!is_array($m)) $m = [];
        $d = $m[$day] ?? ['v' => 0, 'u' => 0, 'p' => [], 's' => []];
        $d['v']++;
        $d['p'][$page] = ($d['p'][$page] ?? 0) + 1;
        if ($new) {
            $d['u']++;
            // provenienza contata una volta per visitatore al giorno; oltre 40 provenienze diverse finiscono in «altro»
            $k = isset($d['s'][$src]) || count($d['s']) < 40 ? $src : 'altro';
            $d['s'][$k] = ($d['s'][$k] ?? 0) + 1;
        }
        $m[$day] = $d;
        $tmp = "$mf." . bin2hex(random_bytes(4)) . '.tmp';
        if (file_put_contents($tmp, json_encode($m, JSON_UNESCAPED_UNICODE)) === false || !rename($tmp, $mf)) throw new RuntimeException('Contatore non scrivibile');
        return true;
    } finally { flock($lock, LOCK_UN); fclose($lock); }
}

/** Ultimi $n giorni (il più vecchio per primo), anche quelli senza visite: [{d, v, u, p, s}]. */
function visite_riepilogo(string $dir, int $n = 90, ?int $t = null): array {
    $now = visite_ora($t); $months = []; $out = [];
    for ($i = $n - 1; $i >= 0; $i--) {
        $day = $now->modify("-$i days"); $mk = $day->format('Y-m'); $dk = $day->format('Y-m-d');
        if (!array_key_exists($mk, $months)) { $f = "$dir/$mk.json"; $months[$mk] = is_file($f) ? (json_decode((string) file_get_contents($f), true) ?: []) : []; }
        $d = $months[$mk][$dk] ?? [];
        $out[] = ['d' => $dk, 'v' => (int) ($d['v'] ?? 0), 'u' => (int) ($d['u'] ?? 0), 'p' => (object) ($d['p'] ?? []), 's' => (object) ($d['s'] ?? [])];
    }
    return $out;
}
