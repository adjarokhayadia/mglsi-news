<?php

/**
 * Gère une connexion PDO unique à la base, partagée par toute l'application.
 * Pattern "singleton" : on ne crée la connexion qu'une seule fois.
 */
class Database
{
    private static ?PDO $instance = null;

    // Paramètres de connexion (déplacés depuis l'ancien config/database.php)
    private const HOST   = 'localhost';
    private const DBNAME = 'mglsi_news';
    private const USER   = 'mglsi_user';
    private const PASS   = 'passer';

    // Constructeur privé : on empêche de faire "new Database()" depuis l'extérieur
    private function __construct()
    {
    }

    public static function getConnection(): PDO
    {
        if (self::$instance === null) {
            try {
                self::$instance = new PDO(
                    "mysql:host=" . self::HOST . ";dbname=" . self::DBNAME . ";charset=utf8mb4",
                    self::USER,
                    self::PASS
                );
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Erreur de connexion à la base de données : " . $e->getMessage());
            }
        }

        return self::$instance;
    }
}
