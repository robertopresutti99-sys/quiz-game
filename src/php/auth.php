<?php
session_start();

// Intercetta solo le richieste di tipo POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Importa la connessione al database PDO
    require_once 'db.php';

    // Raccoglie l'azione da eseguire (login o register)
    $action = filter_input(INPUT_POST, 'action', FILTER_SANITIZE_SPECIAL_CHARS);

    // Raccoglie e sanifica gli input comuni
    $username = trim(filter_input(INPUT_POST, 'username', FILTER_SANITIZE_SPECIAL_CHARS));
    $password = isset($_POST['password']) ? $_POST['password'] : '';

    // Verifica che i campi non siano vuoti
    if (empty($username) || empty($password)) {
        $_SESSION['auth_error'] = "Inserisci sia l'username che la password.";
        header("Location: login");
        exit;
    }

    if ($action === 'register') {
        // Registrazione nuovo utente
        $email = trim(filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL));
        $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

        if (!$email) {
            $_SESSION['auth_error'] = "Indirizzo email non valido.";
            header("Location: login?action=register");
            exit;
        }

        if ($password !== $confirm_password) {
            $_SESSION['auth_error'] = "Le password inserite non coincidono.";
            header("Location: login?action=register");
            exit;
        }

        if (strlen($password) < 6) {
            $_SESSION['auth_error'] = "La password deve contenere almeno 6 caratteri.";
            header("Location: login?action=register");
            exit;
        }

        try {
            // Controlla se l'username esiste già
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username LIMIT 1");
            $stmt->execute([':username' => $username]);
            if ($stmt->fetch()) {
                $_SESSION['auth_error'] = "L'username scelto è già occupato.";
                header("Location: login?action=register");
                exit;
            }

            // Controlla se l'email esiste già
            $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            if ($stmt->fetch()) {
                $_SESSION['auth_error'] = "Questo indirizzo email è già registrato.";
                header("Location: login?action=register");
                exit;
            }

            // Crea l'hash sicuro della password
            $hashed_password = password_hash($password, PASSWORD_BCRYPT);

            // Inserisce il nuovo utente nel database
            $insert_stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
            $insert_stmt->execute([
                ':username' => $username,
                ':email' => $email,
                ':password' => $hashed_password
            ]);

            // Recupera l'ID del nuovo utente
            $new_user_id = $pdo->lastInsertId();

            // Logga l'utente automaticamente rigenerando la sessione
            session_regenerate_id(true);
            $_SESSION['user_id'] = $new_user_id;
            $_SESSION['username'] = $username;

            // Pulisce eventuali messaggi d'errore
            unset($_SESSION['auth_error']);
            
            // Invio Email di Conferma Registrazione
            $to = $email;
            $subject = "Benvenuto su CodeSprint, $username! 🚀";
            
            // Corpo del messaggio in formato HTML responsive ed elegante
            $message = "
            <html>
            <head>
                <title>Registrazione Completata - CodeSprint</title>
                <style>
                    body {
                        font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
                        background-color: #0c0a0f;
                        color: #f1eff5;
                        margin: 0;
                        padding: 0;
                    }
                    .email-container {
                        max-width: 600px;
                        margin: 40px auto;
                        background: #14121a;
                        border: 1px solid #2d2a35;
                        border-radius: 16px;
                        overflow: hidden;
                        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.5);
                    }
                    .header {
                        background: linear-gradient(135deg, #8b5cf6, #3b82f6);
                        padding: 30px;
                        text-align: center;
                    }
                    .header h1 {
                        margin: 0;
                        font-size: 24px;
                        color: #ffffff;
                    }
                    .body-content {
                        padding: 30px;
                        line-height: 1.6;
                        color: #d1cbd9;
                    }
                    .body-content p {
                        margin-bottom: 20px;
                    }
                    .username-highlight {
                        color: #a78bfa;
                        font-weight: bold;
                    }
                    .cta-button {
                        display: inline-block;
                        padding: 12px 24px;
                        margin-top: 10px;
                        background: linear-gradient(135deg, #8b5cf6, #3b82f6);
                        color: #ffffff !important;
                        text-decoration: none;
                        border-radius: 8px;
                        font-weight: bold;
                        font-size: 14px;
                        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
                    }
                    .footer {
                        padding: 20px;
                        text-align: center;
                        font-size: 11px;
                        color: #5d5866;
                        border-top: 1px solid #2d2a35;
                        background: #0f0d14;
                    }
                </style>
            </head>
            <body>
                <div class='email-container'>
                    <div class='header'>
                        <h1>✦ CodeSprint ✦</h1>
                    </div>
                    <div class='body-content'>
                        <p>Ciao <span class='username-highlight'>$username</span>,</p>
                        <p>Il tuo account è stato creato con successo! Ora sei pronto per sfidare le tue conoscenze di JavaScript e conquistare lo Sprint Rank massimo.</p>
                        <p>Ecco le credenziali del tuo account per accedere in futuro:</p>
                        <ul style='background: #1c1a24; padding: 15px 15px 15px 35px; border-radius: 8px; border: 1px solid #2d2a35; list-style-type: square; color: #a78bfa;'>
                            <li><strong>Username:</strong> $username</li>
                            <li><strong>Email:</strong> $email</li>
                        </ul>
                        <p style='text-align: center; margin-top: 30px;'>
                            <a href='http://localhost/quiz-game/' class='cta-button'>Avvia la Sfida Ora</a>
                        </p>
                    </div>
                    <div class='footer'>
                        <p>Ricevi questa email perché ti sei registrato su CodeSprint.</p>
                        <p>&copy; " . date('Y') . " CodeSprint. Tutti i diritti riservati.</p>
                    </div>
                </div>
            </body>
            </html>
            ";

            // Intestazioni per l'email HTML e codifica UTF-8
            $headers = "MIME-Version: 1.0\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
            $headers .= "From: CodeSprint <no-reply@codesprint.local>\r\n";
            $headers .= "Reply-To: no-reply@codesprint.local\r\n";
            $headers .= "X-Mailer: PHP/" . phpversion();

            // Tenta l'invio dell'email in modo silenzioso
            @mail($to, $subject, $message, $headers);

            // Reindirizza al quiz (relativo alla URL del browser /quiz-game/auth)
            header("Location: ./");
            exit;

        } catch (PDOException $e) {
            error_log("Errore di registrazione query: " . $e->getMessage());
            $_SESSION['auth_error'] = "Si è verificato un errore del server. Riprova più tardi.";
            header("Location: login?action=register");
            exit;
        }

    } else {
        // Esecuzione Login Classico
        try {
            // Cerca l'utente nel database
            $stmt = $pdo->prepare("SELECT id, username, password FROM users WHERE username = :username LIMIT 1");
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch();

            // Se l'utente esiste, verifica la password con hash sicuro
            if ($user && password_verify($password, $user['password'])) {
                // Rigenera l'ID di sessione
                session_regenerate_id(true);

                // Salva i dati utente in sessione
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                
                // Rimuove eventuali messaggi di errore precedenti
                unset($_SESSION['auth_error']);

                // Reindirizza al quiz
                header("Location: ./");
                exit;
            } else {
                $_SESSION['auth_error'] = "Credenziali non valide. Riprova.";
                header("Location: login");
                exit;
            }
        } catch (PDOException $e) {
            error_log("Errore di login query: " . $e->getMessage());
            $_SESSION['auth_error'] = "Si è verificato un errore del server. Riprova più tardi.";
            header("Location: login");
            exit;
        }
    }
} else {
    // Se si accede in GET, torna alla home
    header("Location: ./");
    exit;
}
?>
