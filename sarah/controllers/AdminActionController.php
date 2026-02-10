<?php
/**
 * Controller AdminAction
 * Gère les actions sur les réservations (valider, refuser, supprimer)
 */
class AdminActionController {
    private $reservationModel;

    public function __construct($pdo) {
        require_once __DIR__ . '/../models/Reservation.php';
        $this->reservationModel = new Reservation($pdo);
    }

    /**
     * Traiter une action
     */
    public function handle() {
        // Vérifier l'authentification
        if (!isset($_SESSION['admin_logged_in'])) {
            header('Location: admin.php');
            exit;
        }

        // Récupérer les paramètres
        $action = $_GET['action'] ?? '';
        $id = $_GET['id'] ?? 0;

        if (!in_array($action, ['validate', 'reject', 'delete']) || !$id) {
            header('Location: admin.php');
            exit;
        }

        try {
            if ($action === 'delete') {
                // Suppression définitive
                $this->reservationModel->delete($id);
                $message = 'Réservation supprimée avec succès';
            } else {
                // Mise à jour du statut
                $status = $action === 'validate' ? 'validee' : 'refusee';
                $this->reservationModel->updateStatus($id, $status);
                $message = 'Réservation ' . ($action === 'validate' ? 'validée' : 'refusée') . ' avec succès';
            }

            header('Location: admin.php?success=' . urlencode($message));

        } catch (Exception $e) {
            error_log('Erreur action admin: ' . $e->getMessage());
            header('Location: admin.php?error=' . urlencode('Erreur lors de l\'action'));
        }
    }
}
