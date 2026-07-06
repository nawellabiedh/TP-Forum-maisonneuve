<?php
// article-show.php - Afficher un article avec ses détails
require_once('db/connex.php');

// Vérifier si l'ID est présent
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('location: index.php');
    exit();
}

$id = mysqli_real_escape_string($connex, $_GET['id']);

// Récupérer l'article avec l'auteur
$sql = "SELECT forum.*, utilisateur.nom, utilisateur.idUtilisateur 
        FROM forum 
        INNER JOIN utilisateur ON forum.Utilisateur_idUtilisateur = utilisateur.idUtilisateur 
        WHERE forum.idForum = '$id'";

$result = mysqli_query($connex, $sql);

if (mysqli_num_rows($result) == 0) {
    header('location: index.php');
    exit();
}

$article = mysqli_fetch_assoc($result);
$title = $article['titre'];
session_start();
include_once('header.php');

$est_admin = isset($_SESSION['nom_utilisateur']) && strtolower($_SESSION['nom_utilisateur']) === 'anouar';
$est_auteur = isset($_SESSION['id']) && $_SESSION['id'] == $article['idUtilisateur'];
?>

<h1><?= htmlspecialchars($article['titre']) ?></h1>

<div class="article-meta">
    <p>✍️ Par <strong><?= htmlspecialchars($article['nom']) ?></strong></p>
    <p>📅 Publié le <?= date('d/m/Y H:i', strtotime($article['date_creation'])) ?></p>
</div>

<div class="article-content">
    <?= nl2br(htmlspecialchars($article['article'])) ?>
</div>

<div class="article-actions">
    <?php if ($est_auteur): ?>
        <a href="article-edit.php?id=<?= $article['idForum'] ?>" class="btn">✏️ Modifier</a>
    <?php endif; ?>
    <?php if ($est_auteur || $est_admin): ?>
        <form action="article-delete.php" method="post" style="display:inline;">
            <input type="hidden" name="id" value="<?= $article['idForum'] ?>">
            <button type="submit" class="btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet article ?')">
                🗑️ Supprimer
            </button>
        </form>
    <?php endif; ?>
    
    <a href="index.php" class="btn-secondary">⬅️ Retour à l'accueil</a>
</div>

<?php include_once('footer.php'); ?>