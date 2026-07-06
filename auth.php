<?php
// auth.php - Authentification de l'utilisateur

// 1) Vérifier que la requête est en POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location: login.php');
    exit();
}

// 2) Inclure la connexion à la BDD
require_once('db/connex.php');

// 3) Récupérer et nettoyer les données
$nom_utilisateur = isset($_POST['nom_utilisateur']) ? mysqli_real_escape_string($connex, trim($_POST['nom_utilisateur'])) : '';
$mot_de_passe = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';

// 4) Vérifier que les champs ne sont pas vides
if (empty($nom_utilisateur) || empty($mot_de_passe)) {
    header('location: login.php?msg=1');
    exit();
}

// 5) Rechercher l'utilisateur dans la base de données
$sql = "SELECT idUtilisateur, nom, nom_utilisateur, mot_de_passe FROM utilisateur WHERE nom_utilisateur = '$nom_utilisateur'";
$result = mysqli_query($connex, $sql);

// 6) Vérifier si l'utilisateur existe
if (mysqli_num_rows($result) == 1) {
    $utilisateur = mysqli_fetch_assoc($result);
    
    // 7) Vérifier le mot de passe
    $mot_de_passe_hash = $utilisateur['mot_de_passe'];
    $pwd_ok = password_verify($mot_de_passe, $mot_de_passe_hash);
    if (!$pwd_ok && $mot_de_passe === $mot_de_passe_hash) {
        $pwd_ok = true;
    }
    if ($pwd_ok) {
        
        // 8) Créer la session
        session_start();
        session_regenerate_id(); // Anti-fixation de session
        
        $_SESSION['id'] = $utilisateur['idUtilisateur'];
        $_SESSION['nom'] = $utilisateur['nom'];
        $_SESSION['nom_utilisateur'] = $utilisateur['nom_utilisateur'];
        
        // Empreinte digitale (sécurité anti-détournement)
        $_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'] ?? '');
        
        // 9) Rediriger vers l'accueil
        header('location: index.php');
        exit();
        
    } else {
        // Mot de passe incorrect
        header('location: login.php?msg=2');
        exit();
    }
} else {
    // Nom d'utilisateur incorrect
    header('location: login.php?msg=1');
    exit();
}

mysqli_close($connex);
?>