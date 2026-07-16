<?php

class CategorieRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function findAll(): array
    {
        return $this->pdo->query("SELECT * FROM Categorie ORDER BY libelle")->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM Categorie WHERE id = ?");
        $stmt->execute([$id]);
        $result = $stmt->fetch();

        return $result ?: null;
    }

    public function create(string $libelle): int
    {
        $stmt = $this->pdo->prepare("INSERT INTO Categorie (libelle) VALUES (?)");
        $stmt->execute([$libelle]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(int $id, string $libelle): bool
    {
        $stmt = $this->pdo->prepare("UPDATE Categorie SET libelle = ? WHERE id = ?");
        return $stmt->execute([$libelle, $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM Categorie WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
