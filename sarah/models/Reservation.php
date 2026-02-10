<?php
/**
 * Model Reservation
 * Gère toutes les opérations liées aux réservations
 */
class Reservation {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /**
     * Créer une nouvelle réservation
     */
    public function create($data) {
        $sql = "INSERT INTO reservations (name, phone, date, time, location, size, budget, message, image, created_at)
                VALUES (:name, :phone, :date, :time, :location, :size, :budget, :message, :image, NOW())";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':phone' => $data['phone'],
            ':date' => $data['date'],
            ':time' => $data['time'],
            ':location' => $data['location'],
            ':size' => $data['size'],
            ':budget' => $data['budget'],
            ':message' => $data['message'],
            ':image' => $data['image'] ?? null
        ]);

        return $this->pdo->lastInsertId();
    }

    /**
     * Récupérer toutes les réservations avec filtres
     */
    public function getAll($filters = []) {
        $sql = "SELECT * FROM reservations WHERE 1=1";
        $params = [];

        if (isset($filters['status']) && $filters['status'] !== 'all') {
            $sql .= " AND status = :status";
            $params[':status'] = $filters['status'];
        }

        if (isset($filters['date']) && $filters['date'] !== '') {
            $sql .= " AND date = :date";
            $params[':date'] = $filters['date'];
        }

        if (isset($filters['search']) && $filters['search'] !== '') {
            $searchValue = '%' . $filters['search'] . '%';
            $sql .= " AND time LIKE :search";
            $params[':search'] = $searchValue;
        }

        $sql .= " ORDER BY date DESC, created_at DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    /**
     * Récupérer les statistiques
     */
    public function getStats() {
        $sql = "SELECT
            COUNT(*) as total,
            SUM(CASE WHEN status = 'en_attente' THEN 1 ELSE 0 END) as en_attente,
            SUM(CASE WHEN status = 'validee' THEN 1 ELSE 0 END) as validees,
            SUM(CASE WHEN status = 'refusee' THEN 1 ELSE 0 END) as refusees
            FROM reservations";

        return $this->pdo->query($sql)->fetch();
    }

    /**
     * Mettre à jour le statut d'une réservation
     */
    public function updateStatus($id, $status) {
        $sql = "UPDATE reservations SET status = :status WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':status' => $status,
            ':id' => $id
        ]);
    }

    /**
     * Supprimer une réservation
     */
    public function delete($id) {
        $sql = "DELETE FROM reservations WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    /**
     * Récupérer les N dernières images de référence
     */
    public function getRecentImages($limit = 6) {
        $sql = "SELECT image, name, created_at
                FROM reservations
                WHERE image IS NOT NULL
                ORDER BY created_at DESC
                LIMIT :limit";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /**
     * Valider les données de réservation
     */
    public function validate($data) {
        $errors = [];

        if (!isset($data['name']) || trim($data['name']) === '') {
            $errors[] = 'Le nom est requis.';
        } elseif (!preg_match('/^[a-zA-ZÀ-ÿ\s\'-]{2,50}$/u', $data['name'])) {
            $errors[] = 'Le nom doit contenir uniquement des lettres (2-50 caractères).';
        }

        if (!isset($data['phone']) || trim($data['phone']) === '') {
            $errors[] = 'Le numéro de téléphone est requis.';
        } elseif (!preg_match('/^(?:(?:\+|00)33|0)[1-9](?:[\s\.\-]?\d{2}){4}$/', $data['phone'])) {
            $errors[] = 'Numéro de téléphone invalide. Format attendu: 06 12 34 56 78 ou +33 6 12 34 56 78';
        }

        if (!isset($data['date']) || trim($data['date']) === '') {
            $errors[] = 'La date est requise.';
        } else {
            $dateObj = DateTime::createFromFormat('Y-m-d', $data['date']);
            $tomorrow = new DateTime('tomorrow');

            if (!$dateObj || $dateObj->format('Y-m-d') !== $data['date']) {
                $errors[] = 'Date invalide.';
            } else {
                $dateObj->setTime(0,0,0);
                $tomorrow->setTime(0,0,0);
                if ($dateObj < $tomorrow) {
                    $errors[] = 'La date doit être au minimum demain.';
                }
            }
        }

        if (!isset($data['location']) || trim($data['location']) === '') {
            $errors[] = 'L\'endroit du tatouage est requis.';
        }

        if (!isset($data['size']) || trim($data['size']) === '') {
            $errors[] = 'La taille estimée est requise.';
        }

        if (!isset($data['budget']) || trim($data['budget']) === '') {
            $errors[] = 'Le budget estimé est requis.';
        }

        return $errors;
    }
}
