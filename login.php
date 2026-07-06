<?php
// login.php - Page de connexion
$title = "Connexion";
include_once('header.php');

// Messages d'erreur
$msg = '';
if (isset($_GET['msg'])) {
    switch ($_GET['msg']) {
        case '1':
            $msg = '❌ Nom d\'utilisateur incorrect.';
            break;
        case '2':
            $msg = '❌ Mot de passe incorrect.';
            break;
        case '3':
            $msg = '❌ Session expirée. Veuillez vous reconnecter.';
            break;
    }
}

// Message de succès (après inscription)
$success = '';
if (isset($_GET['success']) && $_GET['success'] == 1) {
    $success = '✅ Inscription réussie ! Connectez-vous maintenant.';
}
?>

<h1>🔐 Connexion</h1>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<?php if ($msg): ?>
    <div class="alert alert-danger"><?= $msg ?></div>
<?php endif; ?>

<form action="auth.php" method="post">
    <div class="form-group">
        <label for="nom_utilisateur">Nom d'utilisateur</label>
        <input type="text" name="nom_utilisateur" id="nom_utilisateur" required 
               value="<?= htmlspecialchars($_GET['username'] ?? '') ?>">
    </div>

    <div class="form-group">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" name="mot_de_passe" id="mot_de_passe" required>
    </div>

    <button type="submit" class="btn">Se connecter</button>
    <a href="user-create.php" class="btn-secondary">Pas encore de compte ? Inscrivez-vous</a>
</form>

<?php include_once('footer.php'); ?>