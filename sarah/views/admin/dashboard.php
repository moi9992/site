<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - sarah'tattouille</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
    <div class="admin-header">
        <h1><?= $tab === 'gallery' ? '🖼️ Gestion de la Galerie' : '📋 Gestion des Réservations' ?></h1>
        <a href="?logout" class="logout-btn">Déconnexion</a>
    </div>

    <!-- Onglets de navigation -->
    <div class="tabs" style="padding: 0 20px; margin: 20px 0; border-bottom: 2px solid #333;">
        <a href="?tab=reservations" class="tab-btn <?= $tab === 'reservations' ? 'active' : '' ?>" style="display: inline-block; padding: 12px 24px; text-decoration: none; color: <?= $tab === 'reservations' ? '#fff' : '#888' ?>; border-bottom: 3px solid <?= $tab === 'reservations' ? '#e63946' : 'transparent' ?>;">
            📋 Réservations
        </a>
        <a href="?tab=gallery" class="tab-btn <?= $tab === 'gallery' ? 'active' : '' ?>" style="display: inline-block; padding: 12px 24px; text-decoration: none; color: <?= $tab === 'gallery' ? '#fff' : '#888' ?>; border-bottom: 3px solid <?= $tab === 'gallery' ? '#e63946' : 'transparent' ?>;">
            🖼️ Galerie
        </a>
    </div>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">✓ <?= htmlspecialchars($_GET['success']) ?></div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
    <div class="alert alert-error">✗ <?= htmlspecialchars($_GET['error']) ?></div>
    <?php endif; ?>

    <?php if ($tab === 'reservations'): ?>
    <div class="stats">
        <div class="stat-card">
            <h3>Total</h3>
            <div class="number"><?= $stats['total'] ?></div>
        </div>
        <div class="stat-card">
            <h3>En attente</h3>
            <div class="number" style="color: #ffc107;"><?= $stats['en_attente'] ?></div>
        </div>
        <div class="stat-card">
            <h3>Validées</h3>
            <div class="number" style="color: #4caf50;"><?= $stats['validees'] ?></div>
        </div>
        <div class="stat-card">
            <h3>Refusées</h3>
            <div class="number" style="color: #f44336;"><?= $stats['refusees'] ?></div>
        </div>
    </div>

    <div class="filters">
        <div class="filter-group">
            <a href="?status=all&filter_date=<?= htmlspecialchars($filter_date) ?>&search=<?= htmlspecialchars($search) ?>"
               class="filter-btn <?= $filter_status === 'all' ? 'active' : '' ?>">Toutes</a>
            <a href="?status=en_attente&filter_date=<?= htmlspecialchars($filter_date) ?>&search=<?= htmlspecialchars($search) ?>"
               class="filter-btn <?= $filter_status === 'en_attente' ? 'active' : '' ?>">En attente</a>
            <a href="?status=validee&filter_date=<?= htmlspecialchars($filter_date) ?>&search=<?= htmlspecialchars($search) ?>"
               class="filter-btn <?= $filter_status === 'validee' ? 'active' : '' ?>">Validées</a>
            <a href="?status=refusee&filter_date=<?= htmlspecialchars($filter_date) ?>&search=<?= htmlspecialchars($search) ?>"
               class="filter-btn <?= $filter_status === 'refusee' ? 'active' : '' ?>">Refusées</a>
        </div>

        <form method="get" class="search-box" style="display: flex; gap: 10px; align-items: center;">
            <input type="hidden" name="status" value="<?= htmlspecialchars($filter_status) ?>">
            <input type="date" name="filter_date" placeholder="Filtrer par date" value="<?= htmlspecialchars($filter_date) ?>" style="padding: 8px; border: 1px solid #333; background: #1a1a1a; color: #fff; border-radius: 4px;">
            <select name="search" style="padding: 8px; border: 1px solid #333; background: #1a1a1a; color: #fff; border-radius: 4px; cursor: pointer;">
                <option value="">Tous les créneaux</option>
                <option value="Matin" <?= strpos($search, 'Matin') !== false ? 'selected' : '' ?>>Matin (09:00-12:00)</option>
                <option value="Après-midi" <?= strpos($search, 'Après-midi') !== false ? 'selected' : '' ?>>Après-midi (13:00-16:00)</option>
                <option value="Soir" <?= strpos($search, 'Soir') !== false ? 'selected' : '' ?>>Soir (17:00-19:00)</option>
            </select>
            <button type="submit" class="filter-btn" style="padding: 8px 16px; cursor: pointer;">Filtrer</button>
            <?php if ($filter_date || $search): ?>
                <a href="?status=<?= htmlspecialchars($filter_status) ?>" class="filter-btn" style="padding: 8px 12px; text-decoration: none;">Réinitialiser</a>
            <?php endif; ?>
        </form>
    </div>

    <div class="reservations-table">
        <?php if (count($reservations) > 0): ?>
        <table>
            <thead>
                <tr>
                    <th>Date RDV</th>
                    <th>Créneau</th>
                    <th>Client</th>
                    <th>Téléphone</th>
                    <th>Endroit</th>
                    <th>Budget</th>
                    <th>Statut</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $res): ?>
                <tr>
                    <td><?= date('d/m/Y', strtotime($res['date'])) ?></td>
                    <td><?= htmlspecialchars($res['time']) ?></td>
                    <td><?= htmlspecialchars($res['name']) ?></td>
                    <td><?= htmlspecialchars($res['phone']) ?></td>
                    <td><?= htmlspecialchars($res['location']) ?></td>
                    <td><?= htmlspecialchars($res['budget']) ?></td>
                    <td>
                        <span class="status-badge status-<?= $res['status'] ?>">
                            <?= $res['status'] === 'en_attente' ? 'En attente' :
                                ($res['status'] === 'validee' ? 'Validée' : 'Refusée') ?>
                        </span>
                    </td>
                    <td>
                        <div class="actions">
                            <button class="action-btn btn-view" onclick="showDetails(<?= $res['id'] ?>)">Voir</button>
                            <?php if ($res['status'] !== 'validee'): ?>
                            <a href="admin_action.php?action=validate&id=<?= $res['id'] ?>"
                               class="action-btn btn-validate">✓</a>
                            <?php endif; ?>
                            <?php if ($res['status'] !== 'refusee'): ?>
                            <a href="admin_action.php?action=reject&id=<?= $res['id'] ?>"
                               class="action-btn btn-reject">✗</a>
                            <?php endif; ?>
                            <a href="admin_action.php?action=delete&id=<?= $res['id'] ?>"
                               class="action-btn btn-delete"
                               onclick="return confirm('Êtes-vous sûr de vouloir supprimer définitivement cette réservation ?')">🗑️</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <div class="no-results">
            <p>Aucune réservation trouvée.</p>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>

    <!-- Onglet Galerie -->
    <?php if ($tab === 'gallery'): ?>
    <div style="padding: 20px;">
        <div style="background: #1a1a1a; border-radius: 8px; padding: 20px; margin-bottom: 20px;">
            <h3 style="margin-top: 0; color: #fff;">📸 Ajouter une image à la galerie</h3>
            <form action="gallery_action.php?action=upload" method="post" enctype="multipart/form-data" style="display: flex; gap: 15px; align-items: end; flex-wrap: wrap;">
                <div style="flex: 1; min-width: 200px;">
                    <label for="gallery_image" style="display: block; margin-bottom: 8px; color: #ccc;">Image *</label>
                    <input type="file" id="gallery_image" name="gallery_image" accept="image/*" required style="width: 100%; padding: 8px; background: #0b0b0b; border: 1px solid #333; border-radius: 4px; color: #fff;">
                </div>
                <div style="flex: 1; min-width: 200px;">
                    <label for="title" style="display: block; margin-bottom: 8px; color: #ccc;">Titre (optionnel)</label>
                    <input type="text" id="title" name="title" placeholder="Ex: Tatouage bras" style="width: 100%; padding: 8px; background: #0b0b0b; border: 1px solid #333; border-radius: 4px; color: #fff;">
                </div>
                <button type="submit" class="filter-btn" style="padding: 10px 24px; cursor: pointer; background: #e63946; border: none; color: #fff; border-radius: 4px;">
                    Ajouter à la galerie
                </button>
            </form>
        </div>

        <h3 style="color: #fff; margin: 30px 0 15px;">Images de la galerie (<?= count($galleryImages) ?>)</h3>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
            <?php if (!empty($galleryImages)): ?>
                <?php foreach ($galleryImages as $img): ?>
                <div style="background: #1a1a1a; border-radius: 8px; overflow: hidden; position: relative;">
                    <img src="uploads/gallery/<?= htmlspecialchars($img['filename']) ?>" alt="<?= htmlspecialchars($img['title'] ?? 'Galerie') ?>" style="width: 100%; height: 250px; object-fit: cover; cursor: pointer;" onclick="openImageModal('uploads/gallery/<?= htmlspecialchars($img['filename']) ?>')">
                    <div style="padding: 12px;">
                        <p style="margin: 0 0 8px 0; color: #ccc; font-size: 14px;"><?= htmlspecialchars($img['title'] ?: 'Sans titre') ?></p>
                        <small style="color: #666;"><?= date('d/m/Y', strtotime($img['created_at'])) ?></small>
                        <a href="gallery_action.php?action=delete&id=<?= $img['id'] ?>"
                           onclick="return confirm('Supprimer cette image de la galerie ?')"
                           style="display: inline-block; margin-top: 8px; padding: 6px 12px; background: #d32f2f; color: #fff; text-decoration: none; border-radius: 4px; font-size: 12px;">
                            🗑️ Supprimer
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="color: #888; grid-column: 1 / -1; text-align: center; padding: 40px;">
                    Aucune image dans la galerie. Ajoutez-en une ci-dessus !
                </p>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Modal pour les détails -->
    <div id="detailModal" class="modal">
        <div class="modal-content">
            <span class="close-modal" onclick="closeModal()">&times;</span>
            <div id="modalContent"></div>
        </div>
    </div>

    <!-- Modal pour l'image agrandie -->
    <div id="imageModal" class="modal" style="z-index: 10001;">
        <div class="modal-content" style="max-width: 90vw; max-height: 90vh; padding: 0; background: transparent; border: none;">
            <span class="close-modal" onclick="closeImageModal()" style="position: fixed; top: 20px; right: 30px; font-size: 40px; z-index: 10002; background: rgba(0,0,0,0.7); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">&times;</span>
            <img id="modalImage" src="" alt="Image agrandie" style="max-width: 100%; max-height: 90vh; border-radius: 8px; display: block; margin: auto;">
        </div>
    </div>

    <script>
        const reservations = <?= json_encode($reservations) ?>;

        function showDetails(id) {
            const res = reservations.find(r => r.id == id);
            if (!res) return;

            const statusText = res.status === 'en_attente' ? 'En attente' :
                              (res.status === 'validee' ? 'Validée' : 'Refusée');

            document.getElementById('modalContent').innerHTML = `
                <h2>Détails de la réservation #${res.id}</h2>

                <div class="detail-row">
                    <div class="detail-label">Client</div>
                    <div class="detail-value">${res.name}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Téléphone</div>
                    <div class="detail-value">${res.phone}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Date souhaitée</div>
                    <div class="detail-value">${new Date(res.date).toLocaleDateString('fr-FR')}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Créneau horaire</div>
                    <div class="detail-value">${res.time}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Endroit du tatouage</div>
                    <div class="detail-value">${res.location}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Taille estimée</div>
                    <div class="detail-value">${res.size}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Budget</div>
                    <div class="detail-value">${res.budget}</div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Message</div>
                    <div class="detail-value">${res.message}</div>
                </div>

                ${res.image ? `
                <div class="detail-row">
                    <div class="detail-label">Image de référence</div>
                    <div class="detail-value">
                        <img src="uploads/${res.image}" alt="Référence tatouage"
                             style="max-width: 300px; max-height: 300px; border-radius: 8px; cursor: pointer;"
                             onclick="openImageModal('uploads/${res.image}')">
                        <small style="display: block; color: #888; margin-top: 5px;">Cliquez pour agrandir</small>
                    </div>
                </div>
                ` : ''}

                <div class="detail-row">
                    <div class="detail-label">Statut</div>
                    <div class="detail-value">
                        <span class="status-badge status-${res.status}">${statusText}</span>
                    </div>
                </div>

                <div class="detail-row">
                    <div class="detail-label">Date de réservation</div>
                    <div class="detail-value">${new Date(res.created_at).toLocaleString('fr-FR')}</div>
                </div>
            `;

            document.getElementById('detailModal').classList.add('active');
        }

        function closeModal() {
            document.getElementById('detailModal').classList.remove('active');
        }

        function openImageModal(imageSrc) {
            const imageModal = document.getElementById('imageModal');
            const modalImage = document.getElementById('modalImage');
            modalImage.src = imageSrc;
            imageModal.classList.add('active');
        }

        function closeImageModal() {
            document.getElementById('imageModal').classList.remove('active');
        }

        // Fermer la modal en cliquant à l'extérieur
        document.getElementById('detailModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });

        // Fermer la modal image en cliquant à l'extérieur
        document.getElementById('imageModal').addEventListener('click', function(e) {
            if (e.target === this || e.target.id === 'modalImage') {
                closeImageModal();
            }
        });

        // Fermer avec la touche Échap
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeModal();
                closeImageModal();
            }
        });
    </script>
</body>
</html>
