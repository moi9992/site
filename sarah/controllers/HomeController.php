<?php
/**
 * Controller Home
 * Gère l'affichage de la page d'accueil
 */
class HomeController {

    public function index() {
        // Récupérer les images de la galerie
        $galleryImages = [];
        try {
            require_once __DIR__ . '/../config.php';
            require_once __DIR__ . '/../models/Gallery.php';

            $pdo = getDbConnection();
            $galleryModel = new Gallery($pdo);
            $galleryImages = $galleryModel->getAll(6);
        } catch (Exception $e) {
            error_log('Erreur récupération images galerie: ' . $e->getMessage());
            // En cas d'erreur, on continue avec un tableau vide
        }

        // Inclure la vue de la page d'accueil
        require __DIR__ . '/../views/home.php';
    }
}
