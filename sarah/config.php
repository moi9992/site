<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'sarah_tattouille');
define('DB_USER', 'root');  // Changez si nécessaire
define('DB_PASS', '');      // Changez si vous avez un mot de passe

// Connexion PDO
function getDbConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        return new PDO($dsn, DB_USER, DB_PASS, $options);
    } catch (PDOException $e) {
        error_log('Erreur de connexion BDD: ' . $e->getMessage());
        throw new Exception('Erreur de connexion à la base de données');
    }
}
