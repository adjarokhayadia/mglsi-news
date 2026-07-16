<?php
require_once '../config/database.php';
$base = '../';

$editMode = isset($_GET['id']) && is_numeric($_GET['id']);
$article = ['id' => '', 'titre' => '', 'contenu' => '', 'zone' => 'Senegal', 'categorie' => ''];

if ($editMode) {
    $stmt = $pdo->prepare("SELECT * FROM Article WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $article = $stmt->fetch();
    if (!$article) {
        header('Location: articles.php');
        exit;
    }
}

$pageTitle = $editMode ? 'Modifier un article' : 'Nouvel article';
$error = '';
$categories = $pdo->query("SELECT * FROM Categorie ORDER BY libelle")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre     = trim($_POST['titre'] ?? '');
    $contenu   = trim($_POST['contenu'] ?? '');
    $zone      = $_POST['zone'] ?? 'Senegal';
    $categorie = $_POST['categorie'] ?? '';

    if ($titre === '' || $contenu === '' || $categorie === '') {
        $error = 'Titre, contenu et catégorie sont obligatoires.';
    } else {
        if ($editMode) {
            $stmt = $pdo->prepare(
                "UPDATE Article
                 SET titre = ?, contenu = ?, zone = ?, categorie = ?, dateModification = NOW()
                 WHERE id = ?"
            );
            $stmt->execute([$titre, $contenu, $zone, $categorie, $_POST['id']]);
        } else {
            $stmt = $pdo->prepare(
                "INSERT INTO Article (titre, contenu, zone, categorie)
                 VALUES (?, ?, ?, ?)"
            );
            $stmt->execute([$titre, $contenu, $zone, $categorie]);
        }
        header('Location: articles.php');
        exit;
    }
}

require '../includes/header.php';
?>

<h1 class="page-title"><?= $pageTitle ?></h1>

<?php if ($error): ?>
    <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="post" class="admin-form" style="max-width:640px;">
    <?php if ($editMode): ?>
        <input type="hidden" name="id" value="<?= $article['id'] ?>">
    <?php endif; ?>

    <label for="titre">Titre</label>
    <input type="text" id="titre" name="titre" required
           value="<?= htmlspecialchars($_POST['titre'] ?? $article['titre']) ?>">

    <label for="categorie">Catégorie</label>
    <select id="categorie" name="categorie" required>
        <option value="">— Choisir —</option>
        <?php foreach ($categories as $cat): ?>
            <option value="<?= $cat['id'] ?>"
                <?= (($_POST['categorie'] ?? $article['categorie']) == $cat['id']) ? 'selected' : '' ?>>
                <?= htmlspecialchars($cat['libelle']) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="zone">Zone</label>
    <select id="zone" name="zone">
        <?php foreach (['Senegal' => 'Sénégal', 'International' => 'International'] as $val => $label): ?>
            <option value="<?= $val ?>" <?= (($_POST['zone'] ?? $article['zone']) === $val) ? 'selected' : '' ?>>
                <?= $label ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="contenu">Contenu</label>
    <textarea id="contenu" name="contenu" required><?= htmlspecialchars($_POST['contenu'] ?? $article['contenu']) ?></textarea>

    <div style="margin-top:20px;">
        <button type="submit" class="btn"><?= $editMode ? 'Enregistrer' : 'Publier' ?></button>
        <a href="articles.php" style="margin-left:12px;">Annuler</a>
    </div>
</form>

<?php require '../includes/footer.php'; ?>
