<?php
/**
 * Point d'entrée pour les actions admin
 * Gère la validation, le refus et la suppression des réservations
 */

session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/AdminActionController.php';

try {
    $pdo = getDbConnection();
    $controller = new AdminActionController($pdo);
    $controller->handle();

} catch (Exception $e) {
    error_log('Erreur action admin: ' . $e->getMessage());
    header('Location: admin.php?error=' . urlencode('Erreur lors de l\'action'));
}
