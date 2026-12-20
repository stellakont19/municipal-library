<?php
declare(strict_types=1);

/*
 * Ρυθμίσεις σύνδεσης. Συμπληρώστε τα στοιχεία του δικού σας MySQL server.
 * Για πραγματική εγκατάσταση, μεταφέρετε τα μυστικά σε μεταβλητές περιβάλλοντος.
 */
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_NAME', getenv('DB_NAME') ?: 'municipal_library');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') ?: '');
define('APP_NAME', 'Δημοτική Βιβλιοθήκη Αθηνών');
define('MEMBER_CODE', getenv('MEMBER_CODE') ?: 'MEMB2026');
define('LIBRARIAN_CODE', getenv('LIBRARIAN_CODE') ?: 'LIBR2026');

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
    return $pdo;
}
