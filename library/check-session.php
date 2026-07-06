<?php
// library/check-session.php - Vérification de session sécurisée

// 1) Démarrer la session
session_start();

// 2) Vérifier l'empreinte digitale (anti-détournement de session)
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? '';
if (!isset($_SESSION['fingerPrint']) || 
    $_SESSION['fingerPrint'] !== md5($user_agent)) {
    header('location: login.php?msg=3');
    exit();
}

// 3) Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['id']) || !isset($_SESSION['nom'])) {
    header('location: login.php');
    exit();
}
?>