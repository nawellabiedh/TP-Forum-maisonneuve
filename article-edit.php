<?php
// article-edit.php - Formulaire de modification d'article
require_once('library/check-session.php');

// Vérifier si l'ID est présent
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('location: index.php');
    exit();
}

require_once('db/connex.php');

$id = mysqli_real_escape_string($connex, $_GET['id']);

// Récupérer l'article
$sql = "SELECT * FROM forum WHERE idForum = '$id'";
$result = mysqli_query($connex, $sql);

if (mysqli_num_rows($result) == 0) {
    header('location: index.php');
    exit();
}

$article = mysqli_fetch_assoc($result);

// VÉRIFICATION CRUCIALE : L'utilisateur est-il l'auteur ?
if ($_SESSION['id'] != $article['Utilisateur_idUtilisateur']) {
    header('location: index.php');
    exit();
}

$title = "Modifier l'article";
include_once('header.php');
?>

<h1>✏️ Modifier l'article</h1>

<?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
    <div class="alert alert-danger">Veuillez remplir tous les champs.</div>
<?php endif; ?>

<form action="article-update.php" method="post">
    <input type="hidden" name="id" value="<?= $article['idForum'] ?>">
    
    <div class="form-group">
        <label for="titre">Titre</label>
        <input type="text" name="titre" id="titre" required 
               value="<?= htmlspecialchars($article['titre']) ?>">
    </div>

    <div class="form-group">
        <label for="contenu">Contenu</label>
        <textarea name="contenu" id="contenu" rows="10" required><?= htmlspecialchars($article['article']) ?></textarea>
    </div>

    <button type="submit" class="btn">Mettre à jour</button>
    <a href="article-show.php?id=<?= $article['idForum'] ?>" class="btn-secondary">Annuler</a>
</form>

<?php include_once('footer.php'); ?>