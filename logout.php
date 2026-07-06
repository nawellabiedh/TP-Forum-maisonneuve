<?php
// logout.php - Déconnexion de l'utilisateur

// 1) Démarrer la session
session_start();

// 2) Détruire la session
session_destroy();

// 3) Supprimer les cookies de session (optionnel mais recommandé)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 4) Rediriger vers la page de connexion
header('location: login.php');
exit();
?>