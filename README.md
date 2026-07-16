# MGLSI News — Version 1

Application d'actualités en **PHP procédural** (pas de framework, pas encore de MVC).

## Structure

```
mglsi-news-v1/
├── config/database.php     → connexion PDO à la base
├── includes/header.php     → en-tête + nav catégories (dynamique)
├── includes/footer.php     → pied de page
├── index.php                → accueil, liste des articles, filtre ?categorie=ID
├── article.php               → détail d'un article ?id=ID
├── admin/
│   ├── categories.php        → liste + suppression des catégories
│   ├── categorie_form.php    → ajout / modification d'une catégorie
│   ├── articles.php          → liste + suppression des articles
│   └── article_form.php      → ajout / modification d'un article
├── assets/css/style.css
├── assets/js/script.js
└── database/mglsi_news.sql
```

## Installation locale (WAMP / XAMPP / Laragon / MAMP)

1. Copier le dossier `mglsi-news-v1` dans le répertoire web de ton serveur
   (`htdocs` pour XAMPP/Laragon, `www` pour WAMP).
2. Créer la base de données en important `database/mglsi_news.sql`
   (via phpMyAdmin : onglet "Importer", ou `mysql -u root -p < database/mglsi_news.sql`).
3. Vérifier les identifiants dans `config/database.php` :
   - en local avec XAMPP/Laragon, l'utilisateur est souvent `root` sans mot de passe ;
   - si tu utilises `mglsi_user` / `passer` comme dans le script SQL, décommente les lignes
     `GRANT` dans `database/mglsi_news.sql` avant de l'importer.
4. Ouvrir `http://localhost/mglsi-news-v1/` dans le navigateur.

## Ce qu'il reste à faire toi-même

- Tester chaque fonctionnalité (ajout/modif/suppression d'article et de catégorie,
  filtre par catégorie, page de détail).
- Ajuster `config/database.php` selon ton serveur MySQL réel.
- Ajouter d'autres articles/catégories pour bien vérifier le comportement dynamique.

## Workflow Git demandé par le projet

```bash
# Dans ton dossier de projet, une seule fois :
git init
git add .
git commit -m "Version 1 : PHP procédural, CRUD articles et catégories"

# Créer et pousser la branche v1
git checkout -b v1
git remote add origin <URL_DE_TON_REPO_GITHUB>
git push -u origin v1
```

Pour la suite du projet, chaque nouvelle version part d'une nouvelle branche :

```bash
git checkout -b v2
# ... développement de la v2 ...
git add .
git commit -m "Version 2 : ..."
git push -u origin v2
```

Garde `main`/`master` propre (ou fais-en une branche d'intégration) et garde chaque
version dans sa propre branche pour que l'historique du projet soit lisible par version.
