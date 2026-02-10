<?php
/**
 * Point d'entrée pour les actions sur la galerie
 */

session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/GalleryController.php';

try {
    $pdo = getDbConnection();
    $controller = new GalleryController($pdo);
    $controller->handle();
} catch (Exception $e) {
    error_log('Erreur gallery action: ' . $e->getMessage());
    header('Location: admin.php?error=' . urlencode('Erreur lors de l\'action'));
}
