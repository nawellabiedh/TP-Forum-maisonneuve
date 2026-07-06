<?php
// article-create.php - Formulaire de création d'article
require_once('library/check-session.php');

$title = "Nouvel article";
include_once('header.php');
?>

<h1>✏️ Créer un nouvel article</h1>

<?php if (isset($_GET['error']) && $_GET['error'] == 1): ?>
    <div class="alert alert-danger">Veuillez remplir tous les champs.</div>
<?php endif; ?>

<form action="article-store.php" method="post">
    <div class="form-group">
        <label for="titre">Titre</label>
        <input type="text" name="titre" id="titre" required>
    </div>

    <div class="form-group">
        <label for="contenu">Contenu</label>
        <textarea name="contenu" id="contenu" rows="10" required></textarea>
    </div>

    <button type="submit" class="btn">Publier</button>
    <a href="index.php" class="btn-secondary">Annuler</a>
</form>

<?php include_once('footer.php'); ?>