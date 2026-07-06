<?php
// article-update.php - Mise à jour d'un article
require_once('library/check-session.php');

// Vérifier que la requête est en POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location: index.php');
    exit();
}

// Vérifier que l'ID est présent
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header('location: index.php');
    exit();
}

require_once('db/connex.php');

// Récupérer et nettoyer les données
$id = mysqli_real_escape_string($connex, $_POST['id']);
$titre = isset($_POST['titre']) ? mysqli_real_escape_string($connex, trim($_POST['titre'])) : '';
$contenu = isset($_POST['contenu']) ? mysqli_real_escape_string($connex, trim($_POST['contenu'])) : '';

// Validation
if (empty($titre) || empty($contenu)) {
    header('location: article-edit.php?id=' . $id . '&error=1');
    exit();
}

// VÉRIFICATION CRUCIALE : L'utilisateur est-il l'auteur ?
$sql = "SELECT Utilisateur_idUtilisateur FROM forum WHERE idForum = '$id'";
$result = mysqli_query($connex, $sql);
$article = mysqli_fetch_assoc($result);

if (!$article || $article['Utilisateur_idUtilisateur'] != $_SESSION['id']) {
    header('location: index.php');
    exit();
}

// Mettre à jour l'article
$sql = "UPDATE forum 
        SET titre = '$titre', article = '$contenu' 
        WHERE idForum = '$id'";

if (mysqli_query($connex, $sql)) {
    header('location: article-show.php?id=' . $id . '&success=1');
} else {
    echo "Erreur lors de la mise à jour : " . mysqli_error($connex);
}

mysqli_close($connex);
?>