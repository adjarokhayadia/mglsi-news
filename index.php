<?php
require_once 'src/autoload.php';

$pageTitle = 'Accueil';
$base = '';

$articleRepository = new ArticleRepository();

// Si une catégorie est sélectionnée dans l'URL, on filtre les articles
if (isset($_GET['categorie']) && is_numeric($_GET['categorie'])) {
    $articles = $articleRepository->findByCategorie((int) $_GET['categorie']);
} else {
    $articles = $articleRepository->findAll();
}

require 'includes/header.php';
?>

<h1 class="page-title">Les dernières actualités</h1>

<?php if (count($articles) === 0): ?>
    <p class="empty-state">Aucun article pour le moment dans cette catégorie.</p>
<?php endif; ?>

<div class="articles-list">
    <?php foreach ($articles as $article): ?>
        <article class="article-card">
            <div class="card-meta">
                <?= htmlspecialchars($article['categorie_libelle']) ?>
                <span class="sep">·</span>
                <?= htmlspecialchars($article['zone']) ?>
                <span class="sep">·</span>
                <?= date('d/m/Y', strtotime($article['dateCreation'])) ?>
            </div>
            <h2><a href="article.php?id=<?= $article['id'] ?>"><?= htmlspecialchars($article['titre']) ?></a></h2>
            <p><?= htmlspecialchars(mb_substr($article['contenu'], 0, 220)) ?>...</p>
            <a class="read-more" href="article.php?id=<?= $article['id'] ?>">Lire la suite →</a>
        </article>
    <?php endforeach; ?>
</div>

<?php require 'includes/footer.php'; ?>
