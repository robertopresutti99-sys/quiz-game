<?php
require_once 'src/php/db.php';

try {
    // 1. Crea la tabella se non esiste
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");
    
    // 2. Controlla se la colonna email esiste, altrimenti la aggiunge
    $columns = $pdo->query("SHOW COLUMNS FROM users LIKE 'email'")->fetch();
    if (!$columns) {
        $pdo->exec("ALTER TABLE users ADD COLUMN email VARCHAR(100) NOT NULL UNIQUE AFTER username;");
        echo "<p style='color: #10b981; font-weight: bold; font-family: sans-serif;'>✓ Colonna 'email' aggiunta con successo!</p>";
    } else {
        echo "<p style='color: #3b82f6; font-weight: bold; font-family: sans-serif;'>i La colonna 'email' esiste già.</p>";
    }
    
    // 3. Inserisce un utente di test admin/password123 se non esiste
    $stmt = $pdo->prepare("SELECT id FROM users WHERE username = 'admin' LIMIT 1");
    $stmt->execute();
    if (!$stmt->fetch()) {
        $hashed = password_hash('password123', PASSWORD_BCRYPT);
        $insert = $pdo->prepare("INSERT INTO users (username, email, password) VALUES ('admin', 'admin@codesprint.local', :pass)");
        $insert->execute([':pass' => $hashed]);
        echo "<p style='color: #10b981; font-weight: bold; font-family: sans-serif;'>✓ Utente di test 'admin' (password: 'password123') creato con successo!</p>";
    }
    
    echo "<h2 style='color: #8b5cf6; font-family: sans-serif;'>Setup completato con successo!</h2>";
    echo "<a href='index.php' style='font-family: sans-serif; text-decoration: none; color: #3b82f6;'>Torna al Quiz →</a>";
} catch (PDOException $e) {
    echo "<h2 style='color: #ef4444; font-family: sans-serif;'>Errore durante il setup:</h2>";
    echo "<pre style='background: #f3f4f6; padding: 15px; border-radius: 8px; border: 1px solid #e5e7eb;'>" . htmlspecialchars($e->getMessage()) . "</pre>";
}
?>
