<?php
// index.php - Page d'accueil
session_start();
$title = "Accueil";
include_once('header.php');
require_once('db/connex.php');

// ============================================
// AFFICHER LE MESSAGE DE SUCCÈS (AJOUTÉ)
// ============================================
if (isset($_GET['deleted']) && $_GET['deleted'] == 1): ?>
    <div class="alert alert-success">
        ✅ Article supprimé avec succès !
    </div>
<?php endif; ?>

<?php if (isset($_GET['success']) && $_GET['success'] == 1): ?>
    <div class="alert alert-success">
        ✅ Article publié avec succès !
    </div>
<?php endif; ?>

<h1>📋 Forum des étudiants</h1>

<?php if (isset($_SESSION['id'])): ?>
    <p>Bonjour <strong><?= htmlspecialchars($_SESSION['nom']) ?></strong> !</p>
    <p><a href="article-create.php" class="btn">✏️ Nouvel article</a></p>
<?php else: ?>
    <div class="alert alert-info">
        👋 <a href="login.php">Connectez-vous</a> pour publier des articles.
    </div>
<?php endif; ?>

<?php
// Récupérer tous les articles avec le nom de l'auteur
$sql = "SELECT forum.*, utilisateur.nom 
        FROM forum 
        INNER JOIN utilisateur ON forum.Utilisateur_idUtilisateur = utilisateur.idUtilisateur 
        ORDER BY forum.date_creation DESC";

$result = mysqli_query($connex, $sql);
?>

<?php if (mysqli_num_rows($result) == 0): ?>
    <p>Aucun article pour le moment.</p>
<?php else: ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <div class="article-card">
            <h2>
                <a href="article-show.php?id=<?= $row['idForum'] ?>">
                    <?= htmlspecialchars($row['titre']) ?>
                </a>
            </h2>
            <div class="article-meta">
                <span>✍️ Par <?= htmlspecialchars($row['nom']) ?></span>
                <span>📅 Le <?= date('d/m/Y H:i', strtotime($row['date_creation'])) ?></span>
            </div>
            <div class="article-excerpt">
                <?= htmlspecialchars(substr($row['article'], 0, 200)) ?>...
            </div>
            <a href="article-show.php?id=<?= $row['idForum'] ?>" class="btn">Lire la suite</a>
        </div>
    <?php endwhile; ?>
<?php endif; ?>

<?php
mysqli_close($connex);
include_once('footer.php');
?>