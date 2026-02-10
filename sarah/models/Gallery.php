<?php
/**
 * Model Gallery
 * Gère les images de la galerie publique
 */
class Gallery {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Récupérer toutes les images de la galerie
     */
    public function getAll($limit = null) {
        $sql = "SELECT * FROM gallery ORDER BY created_at DESC";

        if ($limit !== null) {
            $sql .= " LIMIT :limit";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        } else {
            $stmt = $this->pdo->prepare($sql);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Ajouter une image à la galerie
     */
    public function add($filename, $title = null) {
        $sql = "INSERT INTO gallery (filename, title) VALUES (:filename, :title)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':filename' => $filename,
            ':title' => $title
        ]);
    }

    /**
     * Supprimer une image de la galerie
     */
    public function delete($id) {
        // Récupérer le nom du fichier avant de supprimer
        $sql = "SELECT filename FROM gallery WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $image = $stmt->fetch();

        if ($image) {
            // Supprimer le fichier physique
            $filepath = __DIR__ . '/../uploads/gallery/' . $image['filename'];
            if (file_exists($filepath)) {
                unlink($filepath);
            }

            // Supprimer de la BDD
            $sql = "DELETE FROM gallery WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $id]);
        }

        return false;
    }

    /**
     * Compter le nombre d'images
     */
    public function count() {
        $sql = "SELECT COUNT(*) as total FROM gallery";
        return $this->pdo->query($sql)->fetch()['total'];
    }
}
