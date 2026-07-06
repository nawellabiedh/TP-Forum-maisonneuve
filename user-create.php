<?php
// user-create.php - Page d'inscription
$title = "Inscription";
include_once('header.php');

// Messages d'erreur
$error = '';
if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case '1':
            $error = '❌ Veuillez remplir tous les champs.';
            break;
        case '2':
            $error = '❌ Ce nom d\'utilisateur est déjà pris.';
            break;
        case '3':
            $error = '❌ Le mot de passe doit contenir au moins 8 caractères.';
            break;
        case '4':
            $error = '❌ Veuillez entrer une date de naissance valide.';
            break;
    }
}
?>

<h1>📝 Créer un compte</h1>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<form action="user-store.php" method="post">
    <div class="form-group">
        <label for="nom">Nom complet *</label>
        <input type="text" name="nom" id="nom" required 
               value="<?= htmlspecialchars($_GET['nom'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="nom_utilisateur">Nom d'utilisateur *</label>
        <input type="text" name="nom_utilisateur" id="nom_utilisateur" required>
        <small>Choisissez un nom unique pour vous identifier.</small>
    </div>

    <div class="form-group">
        <label for="mot_de_passe">Mot de passe *</label>
        <input type="password" name="mot_de_passe" id="mot_de_passe" required minlength="8">
        <small>Minimum 8 caractères.</small>
    </div>

    <div class="form-group">
        <label for="date_de_naissance">Date de naissance *</label>
        <input type="date" name="date_de_naissance" id="date_de_naissance" required>
    </div>

    <button type="submit" class="btn">S'inscrire</button>
    <a href="login.php" class="btn-secondary">Déjà inscrit ? Se connecter</a>
</form>

<?php include_once('footer.php'); ?>