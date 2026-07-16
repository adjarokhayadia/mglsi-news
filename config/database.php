<?php
// Paramètres de connexion à adapter selon ton environnement (WAMP/XAMPP/serveur)
$host   = 'localhost';
$dbname = 'mglsi_news';
$user   = 'mglsi_user';
$pass   = 'passer';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $user,
        $pass
    );
    // Les erreurs SQL lèvent des exceptions au lieu d'échouer silencieusement
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
