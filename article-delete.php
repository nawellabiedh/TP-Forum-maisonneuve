<?php
// article-delete.php - Suppression d'un article
require_once('library/check-session.php');

// 1) Vérifier que la requête est en POST
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('location: index.php');
    exit();
}

// 2) Vérifier que l'ID est présent
if (!isset($_POST['id']) || !is_numeric($_POST['id'])) {
    header('location: index.php');
    exit();
}

require_once('db/connex.php');

$id = mysqli_real_escape_string($connex, $_POST['id']);

// 3) VÉRIFICATION CRUCIALE : L'utilisateur est-il l'auteur ?
$sql = "SELECT Utilisateur_idUtilisateur FROM forum WHERE idForum = '$id'";
$result = mysqli_query($connex, $sql);
$article = mysqli_fetch_assoc($result);

$est_admin = isset($_SESSION['nom_utilisateur']) && strtolower($_SESSION['nom_utilisateur']) === 'anouar';
if (!$article || ($article['Utilisateur_idUtilisateur'] != $_SESSION['id'] && !$est_admin)) {
    header('location: index.php');
    exit();
}

// 4) Supprimer l'article
$sql = "DELETE FROM forum WHERE idForum = '$id'";

if (mysqli_query($connex, $sql)) {
    // 5) Redirection vers l'accueil avec message de succès
    header('location: index.php?deleted=1');
    exit();
} else {
    echo "Erreur lors de la suppression : " . mysqli_error($connex);
}

mysqli_close($connex);
?>