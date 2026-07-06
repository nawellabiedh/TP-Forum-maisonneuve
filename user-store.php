<?php
// user-store.php - Traitement de l'inscription ET affichage du formulaire

// === TRAITEMENT DU FORMULAIRE ===
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    require_once('db/connex.php');

    $nom = isset($_POST['nom']) ? trim($_POST['nom']) : '';
    $nom_utilisateur = isset($_POST['nom_utilisateur']) ? trim($_POST['nom_utilisateur']) : '';
    $mot_de_passe = isset($_POST['mot_de_passe']) ? $_POST['mot_de_passe'] : '';
    $date_de_naissance = isset($_POST['date_de_naissance']) ? trim($_POST['date_de_naissance']) : '';

    if (empty($nom) || empty($nom_utilisateur) || empty($mot_de_passe) || empty($date_de_naissance)) {
        header('location: user-store.php?error=1&nom=' . urlencode($nom));
        exit();
    }

    if (strlen($mot_de_passe) < 8) {
        header('location: user-store.php?error=3&nom=' . urlencode($nom));
        exit();
    }

    if (!strtotime($date_de_naissance)) {
        header('location: user-store.php?error=4&nom=' . urlencode($nom));
        exit();
    }

    $nom = mysqli_real_escape_string($connex, $nom);
    $nom_utilisateur = mysqli_real_escape_string($connex, $nom_utilisateur);
    $date_de_naissance = mysqli_real_escape_string($connex, $date_de_naissance);

    $check = mysqli_query($connex, "SELECT idUtilisateur FROM utilisateur WHERE nom_utilisateur = '$nom_utilisateur'");
    if (mysqli_num_rows($check) > 0) {
        header('location: user-store.php?error=2&nom=' . urlencode($nom));
        exit();
    }

    $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT);

    $sql = "INSERT INTO utilisateur (nom, nom_utilisateur, mot_de_passe, date_de_naissance)
            VALUES ('$nom', '$nom_utilisateur', '$mot_de_passe_hash', '$date_de_naissance')";

    if (mysqli_query($connex, $sql)) {
        header('location: login.php?success=1');
        exit();
    } else {
        echo "Erreur : " . mysqli_error($connex);
        exit();
    }
}

// === AFFICHAGE DU FORMULAIRE ===
$title = "Inscription";
include_once('header.php');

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
