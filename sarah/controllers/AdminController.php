<?php
/**
 * Controller Admin
 * Gère l'authentification et le dashboard admin
 */
class AdminController {
    private $reservationModel;
    private $adminPassword;
    private $pdo;

    public function __construct($pdo, $adminPassword) {
        require_once __DIR__ . '/../models/Reservation.php';
        $this->pdo = $pdo;
        $this->reservationModel = new Reservation($pdo);
        $this->adminPassword = $adminPassword;
    }

    /**
     * Afficher la page de connexion
     */
    public function login() {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
            if ($_POST['password'] === $this->adminPassword) {
                $_SESSION['admin_logged_in'] = true;
                header('Location: admin.php');
                exit;
            } else {
                $error = 'Mot de passe incorrect';
            }
        }

        require __DIR__ . '/../views/admin/login.php';
    }

    /**
     * Afficher le dashboard
     */
    public function dashboard() {
        // Vérifier l'authentification
        if (!isset($_SESSION['admin_logged_in'])) {
            header('Location: admin.php');
            exit;
        }

        // Récupérer l'onglet actif
        $tab = $_GET['tab'] ?? 'reservations';

        // Récupérer les filtres
        $filter_status = $_GET['status'] ?? 'all';
        $filter_date = $_GET['filter_date'] ?? '';
        $search = $_GET['search'] ?? '';

        // Récupérer les données
        try {
            $reservations = $this->reservationModel->getAll([
                'status' => $filter_status,
                'date' => $filter_date,
                'search' => $search
            ]);

            $stats = $this->reservationModel->getStats();

            // Récupérer les images de la galerie si on est sur l'onglet galerie
            $galleryImages = [];
            if ($tab === 'gallery') {
                require_once __DIR__ . '/../models/Gallery.php';
                $galleryModel = new Gallery($this->pdo);
                $galleryImages = $galleryModel->getAll();
            }

            // Afficher la vue
            require __DIR__ . '/../views/admin/dashboard.php';

        } catch (Exception $e) {
            die('Erreur: ' . htmlspecialchars($e->getMessage()));
        }
    }

    /**
     * Déconnexion
     */
    public function logout() {
        session_destroy();
        header('Location: admin.php');
        exit;
    }
}
