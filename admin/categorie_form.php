<?php
require_once '../src/autoload.php';
$base = '../';

$categorieRepository = new CategorieRepository();

$editMode = isset($_GET['id']) && is_numeric($_GET['id']);
$categorie = ['id' => '', 'libelle' => ''];

if ($editMode) {
    $categorie = $categorieRepository->findById((int) $_GET['id']);
    if (!$categorie) {
        header('Location: categories.php');
        exit;
    }
}

$pageTitle = $editMode ? 'Modifier une catégorie' : 'Nouvelle catégorie';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $libelle = trim($_POST['libelle'] ?? '');

    if ($libelle === '') {
        $error = 'Le libellé est obligatoire.';
    } elseif (mb_strlen($libelle) > 20) {
        $error = 'Le libellé ne doit pas dépasser 20 caractères.';
    } else {
        if ($editMode) {
            $categorieRepository->update((int) $_POST['id'], $libelle);
        } else {
            $categorieRepository->create($libelle);
        }
        header('Location: categories.php');
        exit;
    }
}

require '../includes/header.php';
?>

<h1 class="page-title"><?= $pageTitle ?></h1>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="admin-form" style="max-width:420px;">
    <?php if ($editMode): ?>
        <input type="hidden" name="id" value="<?= $categorie['id'] ?>">
    <?php endif; ?>

    <label for="libelle">Libellé</label>
    <input type="text" id="libelle" name="libelle" maxlength="20" required
           value="<?= htmlspecialchars($_POST['libelle'] ?? $categorie['libelle']) ?>">

    <div style="margin-top:20px;">
        <button type="submit" class="btn"><?= $editMode ? 'Enregistrer' : 'Ajouter' ?></button>
        <a href="categories.php" style="margin-left:12px;">Annuler</a>
    </div>
</form>

<?php require '../includes/footer.php'; ?>
