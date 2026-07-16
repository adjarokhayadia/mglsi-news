<?php
// Ce fichier suppose que $pdo (config/database.php) est déjà chargé par la page appelante
$categories = $pdo->query("SELECT * FROM Categorie ORDER BY libelle")->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?>MGLSI News</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Work+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= isset($base) ? $base : '' ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="masthead">
        <a href="<?= isset($base) ? $base : '' ?>index.php" class="logo">MGLSI <span>News</span></a>
        <p class="tagline">L'actualité du Sénégal et du monde</p>
    </div>
    <nav class="categories-nav">
        <a href="<?= isset($base) ? $base : '' ?>index.php" class="<?= !isset($_GET['categorie']) ? 'active' : '' ?>">Toutes les actualités</a>
        <?php foreach ($categories as $cat): ?>
            <a href="<?= isset($base) ? $base : '' ?>index.php?categorie=<?= $cat['id'] ?>"
               class="<?= (isset($_GET['categorie']) && $_GET['categorie'] == $cat['id']) ? 'active' : '' ?> cat-<?= $cat['id'] ?>">
                <?= htmlspecialchars($cat['libelle']) ?>
            </a>
        <?php endforeach; ?>
        <a href="<?= isset($base) ? $base : '' ?>admin/articles.php" class="admin-link">Administration</a>
    </nav>
</header>
<main class="container">
