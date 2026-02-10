<?php
/**
 * Controller Reservation
 * Gère la création des réservations
 */
class ReservationController {
    private $reservationModel;

    public function __construct($pdo) {
        require_once __DIR__ . '/../models/Reservation.php';
        $this->reservationModel = new Reservation($pdo);
    }

    /**
     * Sauvegarder une réservation (API JSON)
     */
    public function store() {
        header('Content-Type: application/json; charset=utf-8');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
            exit;
        }

        // Gérer l'upload d'image
        $imageName = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/../uploads/';

            // Créer le dossier s'il n'existe pas
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            $fileExtension = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            $maxFileSize = 5 * 1024 * 1024; // 5 Mo

            if (!in_array($fileExtension, $allowedExtensions)) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'errors' => ['Format d\'image non autorisé. Utilisez JPG, PNG ou GIF.']]);
                exit;
            }

            if ($_FILES['image']['size'] > $maxFileSize) {
                http_response_code(422);
                echo json_encode(['ok' => false, 'errors' => ['L\'image est trop volumineuse. Taille maximum : 5 Mo.']]);
                exit;
            }

            // Générer un nom unique
            $imageName = uniqid('tattoo_') . '.' . $fileExtension;
            $uploadPath = $uploadDir . $imageName;

            if (!move_uploaded_file($_FILES['image']['tmp_name'], $uploadPath)) {
                http_response_code(500);
                echo json_encode(['ok' => false, 'error' => 'Erreur lors de l\'upload de l\'image.']);
                exit;
            }
        }

        // Nettoyer les données
        $data = [
            'name' => strip_tags($_POST['name'] ?? ''),
            'phone' => strip_tags($_POST['phone'] ?? ''),
            'message' => strip_tags($_POST['message'] ?? ''),
            'date' => strip_tags($_POST['date'] ?? ''),
            'time' => strip_tags($_POST['time'] ?? ''),
            'location' => strip_tags($_POST['location'] ?? ''),
            'size' => strip_tags($_POST['size'] ?? ''),
            'budget' => strip_tags($_POST['budget'] ?? ''),
            'image' => $imageName
        ];

        // Valider
        $errors = $this->reservationModel->validate($data);

        if (!empty($errors)) {
            http_response_code(422);
            echo json_encode(['ok' => false, 'errors' => $errors]);
            exit;
        }

        // Créer la réservation
        try {
            $id = $this->reservationModel->create($data);
            echo json_encode(['ok' => true, 'message' => 'Réservation enregistrée', 'id' => $id]);
        } catch (Exception $e) {
            error_log('Erreur réservation: ' . $e->getMessage());
            http_response_code(500);
            echo json_encode(['ok' => false, 'error' => 'Erreur lors de l\'enregistrement de la réservation']);
        }
    }
}
