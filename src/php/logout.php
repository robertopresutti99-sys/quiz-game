<?php
session_start();

// Svuota la sessione
$_SESSION = array();

// Cancella i cookie di sessione se attivi
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Distrugge la sessione completamente
session_destroy();

// Reindirizza alla landing page del quiz
header("Location: ./");
exit;
?>
