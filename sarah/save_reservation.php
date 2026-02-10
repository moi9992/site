<?php
/**
 * Point d'entrée pour la sauvegarde des réservations
 * API JSON pour enregistrer une nouvelle réservation
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/controllers/ReservationController.php';

try {
    $pdo = getDbConnection();
    $controller = new ReservationController($pdo);
    $controller->store();

} catch (Exception $e) {
    error_log('Erreur save_reservation: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Erreur serveur']);
}
