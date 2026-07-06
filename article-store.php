<?php
require_once('library/check-session.php');

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location: index.php');
    exit();
}

require_once('db/connex.php');

$titre = isset($_POST['titre']) ? trim($_POST['titre']) : '';
$contenu = isset($_POST['contenu']) ? trim($_POST['contenu']) : '';

if (empty($titre) || empty($contenu)) {
    header('location: article-create.php?error=1');
    exit();
}

$titre = mysqli_real_escape_string($connex, $titre);
$contenu = mysqli_real_escape_string($connex, $contenu);
$id_utilisateur = (int) $_SESSION['id'];

$sql = "INSERT INTO forum (titre, article, Utilisateur_idUtilisateur)
        VALUES ('$titre', '$contenu', $id_utilisateur)";

if (mysqli_query($connex, $sql)) {
    header('location: index.php?success=1');
    exit();
} else {
    echo "Erreur : " . mysqli_error($connex);
}
