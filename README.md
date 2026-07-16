# MGLSI News — Version 2 (Refactoring)

Cette version garde les **mêmes fonctionnalités** que la V1 (accueil, filtre par
catégorie, détail d'article, CRUD articles/catégories), mais le code a été
réorganisé pour préparer la future architecture MVC.

## Ce qui a changé par rapport à la V1

| V1 | V2 |
|---|---|
| `config/database.php` (script de connexion) | `src/Database.php` (classe singleton `Database::getConnection()`) |
| SQL écrit directement dans chaque page | SQL centralisé dans `src/Repository/ArticleRepository.php` et `CategorieRepository.php` |
| `require` manuels de chaque fichier | `src/autoload.php` (autoload automatique des classes) |
| Les pages font requête + affichage | Les pages appellent le repository, puis affichent (préfigure le contrôleur MVC) |

Aucune requête SQL brute ne subsiste dans `index.php`, `article.php` ou les
fichiers du dossier `admin/`. Toute la logique d'accès aux données passe par
les repositories, ce qui évite la duplication et centralise les points de
modification du schéma.

## Structure

```
mglsi-news-v2/
├── src/
│   ├── Database.php               → connexion PDO (singleton)
│   ├── autoload.php                → charge les classes automatiquement
│   └── Repository/
│       ├── ArticleRepository.php   → tout le SQL sur Article
│       └── CategorieRepository.php → tout le SQL sur Categorie
├── includes/header.php, footer.php
├── index.php / article.php
├── admin/categories.php, categorie_form.php, articles.php, article_form.php
├── assets/css/style.css, assets/js/script.js
└── database/mglsi_news.sql
```

## Installation

Identique à la V1 : copier dans `htdocs`, importer `database/mglsi_news.sql`,
vérifier les identifiants dans `src/Database.php` (constantes `HOST`, `DBNAME`,
`USER`, `PASS` en haut de la classe).

## Workflow Git

```bash
git checkout -b v2
# ... coller les fichiers de cette V2 ...
git add .
git commit -m "Version 2 : refactoring - repositories + connexion en singleton"
git push -u origin v2
```

## Prochaine étape (V3 pressentie)

- Introduire un vrai routeur (front controller) : un seul point d'entrée
  `index.php` qui dispatche vers des contrôleurs.
- Séparer clairement Contrôleurs / Vues (dossiers `src/Controller`, `views/`).
- Passer les données du contrôleur à la vue sans logique métier dans le HTML.
