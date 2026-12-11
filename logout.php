<?php
session_start();

// Réinitialise toutes les variables de session
$_SESSION = array();

// Si on veut supprimer le cookie de session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finalement, détruire la session
session_destroy();

header('Location: index.php');
exit;
?>