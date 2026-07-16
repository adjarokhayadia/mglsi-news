<?php
require_once '../src/autoload.php';
$base = '../';
$pageTitle = 'Gestion des articles';

$articleRepository = new ArticleRepository();

if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $articleRepository->delete((int) $_GET['id']);
    header('Location: articles.php?deleted=1');
    exit;
}

$articles = $articleRepository->findAll();

require '../includes/header.php';
?>

<div class="admin-toolbar">
    <h1 class="page-title" style="margin:0;">Articles</h1>
    <a href="article_form.php" class="btn">+ Nouvel article</a>
</div>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Article supprimé avec succès.</div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr><th>ID</th><th>Titre</th><th>Catégorie</th><th>Zone</th><th>Date</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($articles as $a): ?>
            <tr>
                <td><?= $a['id'] ?></td>
                <td><?= htmlspecialchars($a['titre']) ?></td>
                <td><?= htmlspecialchars($a['categorie_libelle']) ?></td>
                <td><?= htmlspecialchars($a['zone']) ?></td>
                <td><?= date('d/m/Y', strtotime($a['dateCreation'])) ?></td>
                <td class="admin-actions">
                    <a class="edit" href="article_form.php?id=<?= $a['id'] ?>">Modifier</a>
                    <a class="delete confirm-delete" data-label="l'article « <?= htmlspecialchars($a['titre']) ?> »"
                       href="articles.php?action=delete&id=<?= $a['id'] ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p style="margin-top:20px;"><a href="categories.php">→ Gérer les catégories</a></p>

<?php require '../includes/footer.php'; ?>
