<?php
// Carica il file .env se presente e popola $_ENV
$envPath = __DIR__ . '/../../.env';
if (file_exists($envPath)) {
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        // Salta i commenti e le righe vuote
        if (empty($line) || strpos($line, '#') === 0) {
            continue;
        }
        
        // Cerca la prima occorrenza del carattere '='
        $equalsPos = strpos($line, '=');
        if ($equalsPos !== false) {
            $name = trim(substr($line, 0, $equalsPos));
            $value = trim(substr($line, $equalsPos + 1));
            
            // Rimuove eventuali virgolette esterne al valore
            $value = trim($value, '"\'');
            
            $_ENV[$name] = $value;
        }
    }
}

// Definisce le costanti dell'applicazione con fallback sicuri in caso di assenza di .env
if (!defined('DB_HOST')) {
    define('DB_HOST', $_ENV['DB_HOST'] ?? 'localhost');
}
if (!defined('DB_NAME')) {
    define('DB_NAME', $_ENV['DB_NAME'] ?? 'codeSprint_db');
}
if (!defined('DB_USER')) {
    define('DB_USER', $_ENV['DB_USER'] ?? 'root');
}
if (!defined('DB_PASS')) {
    define('DB_PASS', $_ENV['DB_PASS'] ?? '');
}
if (!defined('QUIZ_API_KEY')) {
    define('QUIZ_API_KEY', $_ENV['QUIZ_API_KEY'] ?? '');
}
?>
