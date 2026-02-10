<?php
/**
 * Point d'entrée admin
 * Gère l'authentification et le dashboard admin
 */

session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/AdminController.php';

define('ADMIN_PASSWORD', '1234'); // ⚠️ CHANGEZ CE MOT DE PASSE !

try {
    $pdo = getDbConnection();
    $controller = new AdminController($pdo, ADMIN_PASSWORD);

    // Gérer la déconnexion
    if (isset($_GET['logout'])) {
        $controller->logout();
    }

    // Afficher la page appropriée
    if (!isset($_SESSION['admin_logged_in'])) {
        $controller->login();
    } else {
        $controller->dashboard();
    }

} catch (Exception $e) {
    die('Erreur: ' . htmlspecialchars($e->getMessage()));
}
