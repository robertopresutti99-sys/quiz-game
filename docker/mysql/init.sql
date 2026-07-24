-- Inizializzazione automatica del database per l'ambiente Docker
CREATE DATABASE IF NOT EXISTS codeSprint_db DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE codeSprint_db;

-- 1. Tabella Utenti (users)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabella Punteggi e Classifica (scores)
CREATE TABLE IF NOT EXISTS scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    score INT NOT NULL,
    total_questions INT NOT NULL,
    seconds_elapsed INT NOT NULL,
    sprint_class VARCHAR(50) NOT NULL,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Inserimento di un utente amministratore di test predefinito (Password: password123)
INSERT INTO users (username, email, password)
SELECT 'admin', 'admin@codesprint.local', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe11yRz8VqT/V.L./w.aV2G2T.A1/zK5u'
WHERE NOT EXISTS (
    SELECT 1 FROM users WHERE username = 'admin'
);
