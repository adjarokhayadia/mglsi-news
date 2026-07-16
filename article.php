<?php
require_once 'config/database.php';

$base = '';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare(
    "SELECT Article.*, Categorie.libelle AS categorie_libelle
     FROM Article
     JOIN Categorie ON Article.categorie = Categorie.id
     WHERE Article.id = ?"
);
$stmt->execute([$_GET['id']]);
$article = $stmt->fetch();

if (!$article) {
    header('Location: index.php');
    exit;
}

$pageTitle = $article['titre'];
require 'includes/header.php';
?>

<a href="index.php" class="back-link">← Retour aux actualités</a>

<article class="article-detail cat-<?= $article['categorie'] ?>">
    <div class="card-meta">
        <span class="badge"><?= htmlspecialchars($article['categorie_libelle']) ?></span>
        <span class="badge badge-zone"><?= htmlspecialchars($article['zone']) ?></span>
        <span class="card-date">
            Publié le <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?>
            <?php if ($article['dateModification'] != $article['dateCreation']): ?>
                · modifié le <?= date('d/m/Y à H:i', strtotime($article['dateModification'])) ?>
            <?php endif; ?>
        </span>
    </div>
    <h1><?= htmlspecialchars($article['titre']) ?></h1>
    <div class="article-content">
        <?= nl2br(htmlspecialchars($article['contenu'])) ?>
    </div>
</article>

<?php require 'includes/footer.php'; ?>
