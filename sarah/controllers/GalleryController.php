<?php
/**
 * Controller Gallery
 * Gère les actions sur la galerie (admin)
 */
class GalleryController {
    private $galleryModel;

    public function __construct($pdo) {
        require_once __DIR__ . '/../models/Gallery.php';
        $this->galleryModel = new Gallery($pdo);
    }

    /**
     * Gérer les actions (upload, delete)
     */
    public function handle() {
        if (!isset($_SESSION['admin_logged_in'])) {
            header('Location: admin.php');
            exit;
        }

        $action = $_GET['action'] ?? '';

        if ($action === 'upload' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->uploadImage();
        } elseif ($action === 'delete' && isset($_GET['id'])) {
            $this->deleteImage($_GET['id']);
        } else {
            header('Location: admin.php?error=' . urlencode('Action invalide'));
        }
    }

    /**
     * Upload d'une image
     */
    private function uploadImage() {
        if (!isset($_FILES['gallery_image']) || $_FILES['gallery_image']['error'] !== UPLOAD_ERR_OK) {
            header('Location: admin.php?error=' . urlencode('Aucun fichier sélectionné'));
            exit;
        }

        $uploadDir = __DIR__ . '/../uploads/gallery/';

        // Créer le dossier s'il n'existe pas
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileExtension = strtolower(pathinfo($_FILES['gallery_image']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        $maxFileSize = 5 * 1024 * 1024; // 5 Mo

        if (!in_array($fileExtension, $allowedExtensions)) {
            header('Location: admin.php?error=' . urlencode('Format d\'image non autorisé'));
            exit;
        }

        if ($_FILES['gallery_image']['size'] > $maxFileSize) {
            header('Location: admin.php?error=' . urlencode('Image trop volumineuse (max 5 Mo)'));
            exit;
        }

        // Générer un nom unique
        $filename = uniqid('gallery_') . '.' . $fileExtension;
        $uploadPath = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['gallery_image']['tmp_name'], $uploadPath)) {
            $title = strip_tags($_POST['title'] ?? '');
            $this->galleryModel->add($filename, $title);
            header('Location: admin.php?success=' . urlencode('Image ajoutée à la galerie'));
        } else {
            header('Location: admin.php?error=' . urlencode('Erreur lors de l\'upload'));
        }
    }

    /**
     * Supprimer une image
     */
    private function deleteImage($id) {
        if ($this->galleryModel->delete($id)) {
            header('Location: admin.php?success=' . urlencode('Image supprimée'));
        } else {
            header('Location: admin.php?error=' . urlencode('Erreur lors de la suppression'));
        }
    }
}
