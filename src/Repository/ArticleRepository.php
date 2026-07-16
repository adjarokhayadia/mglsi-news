<?php

/**
 * Toutes les requêtes SQL concernant la table Article passent par cette classe.
 * Les pages (index.php, admin/articles.php...) n'écrivent plus de SQL directement.
 */
class ArticleRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    /** Tous les articles, avec le libellé de leur catégorie, du plus récent au plus ancien */
    public function findAll(): array
    {
        $sql = "SELECT Article.*, Categorie.libelle AS categorie_libelle
                FROM Article
                JOIN Categorie ON Article.categorie = Categorie.id
                ORDER BY Article.dateCreation DESC";

        return $this->pdo->query($sql)->fetchAll();
    }

    /** Articles filtrés par catégorie */
    public function findByCategorie(int $categorieId): array
    {
        $sql = "SELECT Article.*, Categorie.libelle AS categorie_libelle
                FROM Article
                JOIN Categorie ON Article.categorie = Categorie.id
                WHERE Article.categorie = ?
                ORDER BY Article.dateCreation DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$categorieId]);
        return $stmt->fetchAll();
    }

    /** Un seul article par son id, ou null s'il n'existe pas */
    public function findById(int $id): ?array
    {
        $sql = "SELECT Article.*, Categorie.libelle AS categorie_libelle
                FROM Article
                JOIN Categorie ON Article.categorie = Categorie.id
                WHERE Article.id = ?";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$id]);
        $result = $stmt->fetch();

        return $result ?: null;
    }

    /** Crée un article, renvoie son nouvel id */
    public function create(string $titre, string $contenu, string $zone, int $categorieId): int
    {
        $sql = "INSERT INTO Article (titre, contenu, zone, categorie) VALUES (?, ?, ?, ?)";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([$titre, $contenu, $zone, $categorieId]);

        return (int) $this->pdo->lastInsertId();
    }

    /** Met à jour un article existant */
    public function update(int $id, string $titre, string $contenu, string $zone, int $categorieId): bool
    {
        $sql = "UPDATE Article
                SET titre = ?, contenu = ?, zone = ?, categorie = ?, dateModification = NOW()
                WHERE id = ?";
        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([$titre, $contenu, $zone, $categorieId, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM Article WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** Nombre d'articles rattachés à une catégorie (utile avant de supprimer une catégorie) */
    public function countByCategorie(int $categorieId): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM Article WHERE categorie = ?");
        $stmt->execute([$categorieId]);

        return (int) $stmt->fetchColumn();
    }
}
