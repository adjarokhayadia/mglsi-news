# MGLSI News – Application d'actualités

Projet réalisé de manière incrémentale (Git/GitHub) jusqu'à une architecture MVC.

## Branches du projet

| Branche | Description |
|---|---|
| [`v1`](../../tree/v1) | Version 1 : HTML, CSS, JavaScript, PHP procédural (fichiers `.php` avec requêtes SQL directes) |
| [`v2`](../../tree/v2) | Version 2 : refactorisation vers une architecture **MVC** (dossier `src/`, `Repository`, `Database`, autoload) |

## Fonctionnalités

- Page d'accueil listant toutes les actualités
- Filtrage par catégorie (Sport, Santé, Politique, Économie, ...)
- Page de détail d'un article
- Articles Sénégal / International
- Données dynamiques (base de données MySQL)
- CRUD complet : ajout / modification / suppression d'un article et d'une catégorie

## Comment tester

1. Se placer sur la branche voulue : `git checkout v1` ou `git checkout v2`
2. Importer `database/mglsi_news.sql` dans MySQL
3. Configurer les identifiants dans `config/database.php` (v1) ou `src/Database.php` (v2)
4. Lancer un serveur PHP local : `php -S localhost:8000`
