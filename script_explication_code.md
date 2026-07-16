# Script de présentation — MGLSI News V2 (Refactoring)

*Support à lire/suivre à l'oral. Chaque section correspond à un fichier ou une notion à expliquer.*

---

## 1. Introduction (30 secondes)

"Cette version 2 garde exactement les mêmes fonctionnalités que la V1 : accueil,
filtre par catégorie, page de détail, et gestion (ajout/modification/suppression)
des articles et des catégories. Ce qui change, c'est **l'organisation interne du
code** — on parle de *refactoring*. L'objectif est de préparer le terrain pour
une vraie architecture MVC dans une version future."

---

## 2. Le problème de la V1 (30 secondes)

"Dans la V1, chaque page — `index.php`, `article.php`, `admin/articles.php`...
— écrivait ses propres requêtes SQL directement dans le fichier. Résultat :
la requête qui récupère un article avec sa catégorie était dupliquée à plusieurs
endroits. Si un jour je change le nom d'une colonne dans la base, je dois
modifier le code à plusieurs endroits différents — c'est source d'erreurs."

---

## 3. Vue d'ensemble de la nouvelle architecture (30 secondes)

"J'ai introduit trois nouveautés dans le dossier `src/` :

1. `Database.php` — une classe qui gère la connexion à la base
2. `autoload.php` — charge automatiquement les classes
3. `Repository/` — deux classes qui centralisent tout le SQL

Les pages (`index.php`, `admin/articles.php`, etc.) ne contiennent plus aucune
requête SQL : elles appellent des méthodes comme `findAll()` ou `create(...)`."

---

## 4. `src/Database.php` — le singleton (1 minute)

"Cette classe gère la connexion à la base de données avec le pattern
**singleton**. Concrètement, ça veut dire qu'une seule connexion PDO est
créée pour toute l'exécution de la page, même si plusieurs repositories en
ont besoin.

Trois éléments techniques à souligner :
- Le constructeur est `private` : personne ne peut faire `new Database()`
  depuis l'extérieur de la classe.
- La méthode `getConnection()` est `static` : on l'appelle directement sur la
  classe, sans instancier d'objet — `Database::getConnection()`.
- Une variable statique `$instance` garde en mémoire la connexion déjà créée :
  si elle existe déjà, on la réutilise plutôt que d'en recréer une."

*(Montrer le code, pointer le `if (self::$instance === null)`)*

---

## 5. `src/autoload.php` — le chargement automatique (45 secondes)

"Sans autoload, il aurait fallu écrire, en haut de chaque page :
```php
require 'src/Database.php';
require 'src/Repository/ArticleRepository.php';
require 'src/Repository/CategorieRepository.php';
```
À la place, `spl_autoload_register()` enregistre une fonction que PHP appelle
automatiquement dès qu'il rencontre une classe qu'il ne connaît pas encore —
par exemple `new ArticleRepository()`. La fonction cherche le fichier
correspondant dans `src/` et le charge toute seule. Ça évite les oublis de
`require` et allège chaque page."

---

## 6. Les Repositories — le cœur du refactoring (2 minutes)

"C'est la partie la plus importante. `ArticleRepository` et
`CategorieRepository` sont deux classes qui **encapsulent** tout l'accès aux
données. Chaque méthode correspond à une action précise :

- `findAll()` — récupérer tous les éléments
- `findById($id)` — récupérer un seul élément
- `findByCategorie($id)` — pour le filtre par catégorie
- `create(...)` — insérer
- `update($id, ...)` — modifier
- `delete($id)` — supprimer
- `countByCategorie($id)` — utilisé pour empêcher de supprimer une catégorie
  encore utilisée par des articles

Avantage concret : si demain je veux changer la façon dont les articles sont
triés, ou ajouter une colonne, **je modifie un seul endroit** — le repository —
au lieu de chercher dans toutes les pages qui utilisent des articles."

*(Montrer un exemple, par ex. `findAll()` dans ArticleRepository.php)*

---

## 7. `index.php` — comment la page utilise le repository (1 minute)

"Regardons `index.php` maintenant : il ne reste presque plus de logique
d'accès aux données.

```php
$articleRepository = new ArticleRepository();

if (isset($_GET['categorie']) && is_numeric($_GET['categorie'])) {
    $articles = $articleRepository->findByCategorie((int) $_GET['categorie']);
} else {
    $articles = $articleRepository->findAll();
}
```

La page se contente de décider **quelle méthode appeler** selon l'URL, puis
elle affiche le résultat en HTML. Elle ne sait plus du tout comment les
données sont stockées ni comment la requête SQL est écrite — c'est le rôle du
repository. C'est le début d'une séparation entre logique métier et
affichage, qui deviendra plus stricte dans une vraie architecture MVC."

---

## 8. `article.php` et les pages `admin/*.php` (1 minute)

"Le même principe s'applique partout :
- `article.php` appelle `findById()`
- `admin/articles.php` appelle `findAll()` et `delete()`
- `admin/article_form.php` appelle `create()` ou `update()` selon qu'on est
  en train d'ajouter ou de modifier un article
- `admin/categories.php` appelle `countByCategorie()` avant de supprimer,
  pour éviter de casser l'intégrité référentielle (un article ne doit jamais
  pointer vers une catégorie qui n'existe plus)."

---

## 9. Ce qui n'a PAS changé (30 secondes)

"Je précise que les fonctionnalités visibles par l'utilisateur sont
**identiques** à la V1 — c'est normal, un refactoring ne change pas le
comportement, seulement l'organisation du code. J'en ai profité pour
simplifier un peu l'interface visuelle (moins de badges colorés), mais ce
n'est pas l'objet principal de cette version."

---

## 10. Conclusion et prochaine étape (30 secondes)

"Cette V2 pose les bases de l'architecture MVC : les repositories jouent déjà
un rôle proche du **Modèle**. La prochaine étape logique serait d'introduire
un vrai **Contrôleur** (qui orchestre la logique) et des **Vues** séparées
(qui ne contiennent que du HTML), avec éventuellement un routeur central. Ce
sera l'objet de la V3."

---

## Questions probables à anticiper

- **"Pourquoi un singleton et pas une connexion à chaque page ?"**
  → Pour éviter d'ouvrir plusieurs connexions inutiles à la base si plusieurs
  repositories sont utilisés sur la même page.
- **"C'est quoi la différence entre Repository et Modèle en MVC ?"**
  → Un Repository est un sous-ensemble du rôle du Modèle : il gère l'accès aux
  données. Un vrai Modèle MVC engloberait aussi les règles métier (validation,
  calculs). Ici la validation est encore dans les pages `admin/*_form.php`,
  ce qui sera à déplacer dans une prochaine version.
- **"Pourquoi ne pas avoir tout de suite fait du MVC complet ?"**
  → Approche incrémentale demandée par le projet : chaque version doit rester
  compréhensible et testable avant de passer à la suivante.
