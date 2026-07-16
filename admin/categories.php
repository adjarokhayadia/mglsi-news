<?php
require_once '../src/autoload.php';
$base = '../';
$pageTitle = 'Gestion des catégories';

$categorieRepository = new CategorieRepository();
$articleRepository = new ArticleRepository();

// Suppression d'une catégorie
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    // On vérifie qu'aucun article n'utilise cette catégorie avant de supprimer
    if ($articleRepository->countByCategorie($id) > 0) {
        $error = "Impossible de supprimer : des articles utilisent encore cette catégorie.";
    } else {
        $categorieRepository->delete($id);
        header('Location: categories.php?deleted=1');
        exit;
    }
}

$categories = $categorieRepository->findAll();

require '../includes/header.php';
?>

<div class="admin-toolbar">
    <h1 class="page-title" style="margin:0;">Catégories</h1>
    <a href="categorie_form.php" class="btn">+ Nouvelle catégorie</a>
</div>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Catégorie supprimée avec succès.</div>
<?php endif; ?>
<?php if (isset($error)): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr><th>ID</th><th>Libellé</th><th>Actions</th></tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $cat): ?>
            <tr>
                <td><?= $cat['id'] ?></td>
                <td><?= htmlspecialchars($cat['libelle']) ?></td>
                <td class="admin-actions">
                    <a class="edit" href="categorie_form.php?id=<?= $cat['id'] ?>">Modifier</a>
                    <a class="delete confirm-delete" data-label="la catégorie « <?= htmlspecialchars($cat['libelle']) ?> »"
                       href="categories.php?action=delete&id=<?= $cat['id'] ?>">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p style="margin-top:20px;"><a href="articles.php">→ Gérer les articles</a></p>

<?php require '../includes/footer.php'; ?>
