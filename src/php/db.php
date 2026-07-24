<?php
// Carica la configurazione delle variabili d'ambiente
require_once __DIR__ . '/config.php';

try {
    // Configura la stringa di connessione DSN
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    
    // Crea un'istanza dell'oggetto PDO
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Gestione eccezioni per errori query
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch di array associativi di default
        PDO::ATTR_EMULATE_PREPARES => false, // Disabilita l'emulazione dei prepared statements per maggiore sicurezza
    ]);
} catch (PDOException $e) {
    // Gestione dell'errore di connessione in modo sicuro senza esporre credenziali
    error_log("Connessione DB fallita: " . $e->getMessage());
    die("Errore di connessione al database. Riprova più tardi.");
}
?>
