<?php
require_once 'config/database.php';

$pageTitle = 'Accueil';
$base = '';

// Si une catégorie est sélectionnée dans l'URL, on filtre les articles
if (isset($_GET['categorie']) && is_numeric($_GET['categorie'])) {
    $stmt = $pdo->prepare(
        "SELECT Article.*, Categorie.libelle AS categorie_libelle
         FROM Article
         JOIN Categorie ON Article.categorie = Categorie.id
         WHERE Article.categorie = ?
         ORDER BY Article.dateCreation DESC"
    );
    $stmt->execute([$_GET['categorie']]);
} else {
    $stmt = $pdo->query(
        "SELECT Article.*, Categorie.libelle AS categorie_libelle
         FROM Article
         JOIN Categorie ON Article.categorie = Categorie.id
         ORDER BY Article.dateCreation DESC"
    );
}
$articles = $stmt->fetchAll();

require 'includes/header.php';
?>

<h1 class="page-title">Les dernières actualités</h1>

<?php if (count($articles) === 0): ?>
    <p class="empty-state">Aucun article pour le moment dans cette catégorie.</p>
<?php endif; ?>

<div class="articles-list">
    <?php foreach ($articles as $article): ?>
        <article class="article-card cat-<?= $article['categorie'] ?>">
            <div class="card-meta">
                <span class="badge"><?= htmlspecialchars($article['categorie_libelle']) ?></span>
                <span class="badge badge-zone"><?= htmlspecialchars($article['zone']) ?></span>
                <span class="card-date"><?= date('d/m/Y', strtotime($article['dateCreation'])) ?></span>
            </div>
            <h2><a href="article.php?id=<?= $article['id'] ?>"><?= htmlspecialchars($article['titre']) ?></a></h2>
            <p><?= htmlspecialchars(mb_substr($article['contenu'], 0, 220)) ?>...</p>
            <a class="read-more" href="article.php?id=<?= $article['id'] ?>">Lire la suite →</a>
        </article>
    <?php endforeach; ?>
</div>

<?php require 'includes/footer.php'; ?>
