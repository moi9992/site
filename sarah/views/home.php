<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sarah, tatoueuse — créations sur-mesure et style unique.">
    <title>sarah'tattouille — Tatouage & Art</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body>
<?php require __DIR__ . '/../includes/header.php'; ?>

  <main>
    <section class="hero">
      <div>
        <h1>sarah'tattouille</h1>
        <p>Artiste tatoueuse — créations personnalisées, hygiène irréprochable et respect du style. Je travaille le noir et gris, la couleur et les motifs fins.</p>
        <a class="btn" href="#contact">Réserver une séance</a>
      </div>
      <div class="card">
        <img src="https://picsum.photos/seed/tattoo1/600/800" alt="Exemple de tatouage">
        <p>Studio propre et chaleureux — RDV sur réservation seulement.</p>
      </div>
    </section>

    <section id="about">
      <div class="card">
        <h2>À propos</h2>
        <p>Je suis Sarah, passionnée par le dessin et le tatouage depuis plus de 8 ans. Mon approche est à la fois artistique et attentive à la peau et à la douleur du client. Chaque projet est discuté et adapté.</p>
      </div>
    </section>

    <section id="services">
      <h3>Services</h3>
      <div class="services">
        <div class="service">
          <strong>Tatouage personnalisé</strong>
          <p>Conception unique selon vos idées et votre morphologie.</p>
        </div>
        <div class="service">
          <strong>Recouvrement / Cover-up</strong>
          <p>Transformer un ancien tatouage en une œuvre nouvelle.</p>
        </div>
        <div class="service">
          <strong>Réparation & retouches</strong>
          <p>Amélioration de pièces déjà existantes.</p>
        </div>
      </div>
    </section>

    <section id="gallery">
      <h3>Galerie</h3>
      <div class="gallery">
        <?php if (!empty($galleryImages)): ?>
          <?php foreach ($galleryImages as $img): ?>
            <img src="uploads/gallery/<?= htmlspecialchars($img['filename']) ?>"
                 alt="<?= htmlspecialchars($img['title'] ?? 'Tatouage') ?>"
                 onclick="openGalleryModal('uploads/gallery/<?= htmlspecialchars($img['filename']) ?>', '<?= htmlspecialchars($img['title'] ?? 'Tatouage') ?>')"
                 style="cursor: pointer;">
          <?php endforeach; ?>
        <?php else: ?>
          <!-- Images par défaut si aucune image dans la BDD -->
          <img src="https://picsum.photos/seed/t1/600/400" alt="tatouage 1">
          <img src="https://picsum.photos/seed/t2/600/400" alt="tatouage 2">
          <img src="https://picsum.photos/seed/t3/600/400" alt="tatouage 3">
          <img src="https://picsum.photos/seed/t4/600/400" alt="tatouage 4">
          <img src="https://picsum.photos/seed/t5/600/400" alt="tatouage 5">
          <img src="https://picsum.photos/seed/t6/600/400" alt="tatouage 6">
        <?php endif; ?>
      </div>
    </section>

    <section id="contact" class="contact">
      <div>
        <h3>Contact & Réservations</h3>
        <p>Remplissez le formulaire pour proposer une date et une idée de projet. Je reviens vers vous rapidement.</p>
        <form id="contactForm" method="post" action="save_reservation.php" enctype="multipart/form-data">
          <label for="name">Nom</label>
          <input id="name" name="name" required>
          <label for="phone">Numéro de téléphone</label>
          <input id="phone" name="phone" type="tel" placeholder="06 12 34 56 78" required>
          <label for="date">Date souhaitée</label>
          <input id="date" name="date" type="date" required min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
          <label for="time">Créneau</label>
          <div class="timeslots" role="radiogroup" aria-label="Choisir un créneau">
            <input type="radio" id="slot-matin" class="timeslot-input" name="time" value="Matin (09:00-12:00)" checked>
            <label for="slot-matin" class="timeslot-label">
              Matin
              <small>09:00–12:00</small>
            </label>

            <input type="radio" id="slot-aprem" class="timeslot-input" name="time" value="Après-midi (13:00-16:00)">
            <label for="slot-aprem" class="timeslot-label">
              Après-midi
              <small>13:00–16:00</small>
            </label>

            <input type="radio" id="slot-soir" class="timeslot-input" name="time" value="Soir (17:00-19:00)">
            <label for="slot-soir" class="timeslot-label">
              Soir
              <small>17:00–19:00</small>
            </label>
          </div>
            <label for="location">Endroit du tatouage</label>
          <button type="button" class="toggle-options-btn" data-toggle="locations-group">Voir toutes les options ▼</button>
          <div class="locations-group collapsed" id="locations-group">
            <div class="locations" role="group" aria-label="Choisir un endroit">
              <input type="radio" id="loc-bras" class="location-input" name="location" value="Bras" required>
              <label for="loc-bras" class="location-label">Bras</label>

              <input type="radio" id="loc-avbras" class="location-input" name="location" value="Avant-bras">
              <label for="loc-avbras" class="location-label">Avant-bras</label>

              <input type="radio" id="loc-poignet" class="location-input" name="location" value="Poignet">
              <label for="loc-poignet" class="location-label">Poignet</label>

              <input type="radio" id="loc-main" class="location-input" name="location" value="Main / Doigts">
              <label for="loc-main" class="location-label">Main / Doigts</label>

              <input type="radio" id="loc-epaule" class="location-input" name="location" value="Épaule">
              <label for="loc-epaule" class="location-label">Épaule</label>

              <input type="radio" id="loc-dos" class="location-input" name="location" value="Dos">
              <label for="loc-dos" class="location-label">Dos</label>

              <input type="radio" id="loc-poitrine" class="location-input" name="location" value="Poitrine">
              <label for="loc-poitrine" class="location-label">Poitrine</label>

              <input type="radio" id="loc-cotes" class="location-input" name="location" value="Côtes">
              <label for="loc-cotes" class="location-label">Côtes</label>

              <input type="radio" id="loc-jambe" class="location-input" name="location" value="Jambe">
              <label for="loc-jambe" class="location-label">Jambe</label>

              <input type="radio" id="loc-mollet" class="location-input" name="location" value="Mollet">
              <label for="loc-mollet" class="location-label">Mollet</label>

              <input type="radio" id="loc-cheville" class="location-input" name="location" value="Cheville">
              <label for="loc-cheville" class="location-label">Cheville</label>

              <input type="radio" id="loc-nuque" class="location-input" name="location" value="Nuque">
              <label for="loc-nuque" class="location-label">Nuque</label>

              <input type="radio" id="loc-autre" class="location-input" name="location" value="Autre">
              <label for="loc-autre" class="location-label">Autre</label>
            </div>
          </div>
            <label for="size">Taille estimée du tatouage</label>
            <input id="size" name="size" type="text" placeholder="Ex: 10x5 cm, 15 cm de diamètre..." required>
            <label for="budget">Budget estimé</label>
          <button type="button" class="toggle-options-btn" data-toggle="budgets-group">Voir toutes les options ▼</button>
          <div class="budgets-group collapsed" id="budgets-group">
            <div class="budgets" role="group" aria-label="Choisir un budget">
              <input type="radio" id="budget-1" class="budget-input" name="budget" value="Moins de 100€" required>
              <label for="budget-1" class="budget-label">Moins de 100€</label>

              <input type="radio" id="budget-2" class="budget-input" name="budget" value="100€ - 250€">
              <label for="budget-2" class="budget-label">100€ - 250€</label>

              <input type="radio" id="budget-3" class="budget-input" name="budget" value="250€ - 500€">
              <label for="budget-3" class="budget-label">250€ - 500€</label>

              <input type="radio" id="budget-4" class="budget-input" name="budget" value="500€ - 1000€">
              <label for="budget-4" class="budget-label">500€ - 1000€</label>

              <input type="radio" id="budget-5" class="budget-input" name="budget" value="Plus de 1000€">
              <label for="budget-5" class="budget-label">Plus de 1000€</label>
            </div>
          </div>
          <label for="message">Message</label>
          <textarea id="message" name="message" required></textarea>
          <label for="image">Image de référence (optionnelle)</label>
          <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/jpg,image/gif">
          <small style="color: #888; font-size: 0.9em;">Formats acceptés : JPG, PNG, GIF. Taille max : 5 Mo</small>
          <div class="form-actions">
            <button class="btn" type="submit">Envoyer</button>
          </div>
        </form>
        <div id="formMsg">Message envoyé — merci ! ✨</div>
      </div>
      <aside class="card">
        <h4>Informations</h4>
        <p>📍 Monthermé • Studio sur rendez-vous<br>📧 <a href="mailto:contact@sarah-tattouille.fr">contact@sarah-tattouille.fr</a></p>
        <p>Suivez-moi : <span style="color:#fff">Instagram @sarah_tattouille</span></p>
      </aside>
    </section>
  </main>

  <?php include __DIR__ . '/../includes/footer.php'; ?>

  <!-- Modal pour agrandir les images de galerie -->
  <div id="galleryModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.95); z-index: 9999; align-items: center; justify-content: center;">
    <span onclick="closeGalleryModal()" style="position: fixed; top: 20px; right: 30px; font-size: 40px; color: #fff; cursor: pointer; z-index: 10001; background: rgba(0,0,0,0.7); width: 50px; height: 50px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">&times;</span>
    <div style="max-width: 90vw; max-height: 90vh; text-align: center;">
      <img id="galleryModalImage" src="" alt="" style="max-width: 100%; max-height: 85vh; border-radius: 8px; display: block; margin: 0 auto;">
      <p id="galleryModalTitle" style="color: #fff; margin-top: 15px; font-size: 1.2rem;"></p>
    </div>
  </div>

  <script>
    function openGalleryModal(imageSrc, title) {
      const modal = document.getElementById('galleryModal');
      const img = document.getElementById('galleryModalImage');
      const titleEl = document.getElementById('galleryModalTitle');

      img.src = imageSrc;
      titleEl.textContent = title;
      modal.style.display = 'flex';
      document.body.style.overflow = 'hidden'; // Empêche le scroll
    }

    function closeGalleryModal() {
      const modal = document.getElementById('galleryModal');
      modal.style.display = 'none';
      document.body.style.overflow = 'auto'; // Réactive le scroll
    }

    // Fermer avec la touche Échap
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeGalleryModal();
      }
    });

    // Fermer en cliquant en dehors de l'image
    document.getElementById('galleryModal').addEventListener('click', function(e) {
      if (e.target === this) {
        closeGalleryModal();
      }
    });
  </script>

    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fr.js"></script>
    <script src="js/script.js"></script>
  </html>
