<?php
require_once 'src/autoload.php';

$base = '';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$articleRepository = new ArticleRepository();
$article = $articleRepository->findById((int) $_GET['id']);

if (!$article) {
    header('Location: index.php');
    exit;
}

$pageTitle = $article['titre'];
require 'includes/header.php';
?>

<a href="index.php" class="back-link">← Retour aux actualités</a>

<article class="article-detail">
    <div class="card-meta">
        <?= htmlspecialchars($article['categorie_libelle']) ?>
        <span class="sep">·</span>
        <?= htmlspecialchars($article['zone']) ?>
        <span class="sep">·</span>
        Publié le <?= date('d/m/Y à H:i', strtotime($article['dateCreation'])) ?>
        <?php if ($article['dateModification'] != $article['dateCreation']): ?>
            · modifié le <?= date('d/m/Y à H:i', strtotime($article['dateModification'])) ?>
        <?php endif; ?>
    </div>
    <h1><?= htmlspecialchars($article['titre']) ?></h1>
    <div class="article-content">
        <?= nl2br(htmlspecialchars($article['contenu'])) ?>
    </div>
</article>

<?php require 'includes/footer.php'; ?>
