document.addEventListener('DOMContentLoaded', function(){
  const dateInput = document.getElementById('date');
  if (dateInput && window.flatpickr) {
    const tomorrow = new Date();
    tomorrow.setDate(tomorrow.getDate() + 1);
    flatpickr(dateInput, {
      dateFormat: 'Y-m-d',
      minDate: tomorrow,
      locale: 'fr',
      disableMobile: true
    });
  }
  const form = document.getElementById('contactForm');
  const msg = document.getElementById('formMsg');

  if (!form) return;

  form.addEventListener('submit', function(e){
    e.preventDefault();
    const submitBtn = form.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    msg.style.display = 'block';
    msg.textContent = 'Enregistrement en cours...';

    const data = new FormData(form);

    fetch(form.action, { method: 'POST', body: data })
      .then(r => r.json())
      .then(json => {
        if (json.ok) {
          msg.textContent = 'Réservation enregistrée — merci ! ✨';
          form.reset();
        } else if (json.errors) {
          msg.textContent = json.errors.join(' ');
        } else {
          msg.textContent = json.error || 'Erreur serveur';
        }
      })
      .catch(() => { msg.textContent = 'Erreur réseau, réessayez.'; })
      .finally(() => { submitBtn.disabled = false; });
  });


  document.querySelectorAll('.toggle-options-btn').forEach(btn => {
    btn.addEventListener('click', function(e){
      e.preventDefault();
      const targetId = this.getAttribute('data-toggle');
      const targetGroup = document.getElementById(targetId);

      if (targetGroup) {
        targetGroup.classList.toggle('collapsed');
        const isOpen = !targetGroup.classList.contains('collapsed');
        this.textContent = isOpen ? 'Voir moins les options ▲' : 'Voir toutes les options ▼';
      }
    });
  });

document.querySelectorAll('.location-input').forEach(input => {
  input.addEventListener('change', function(){
    const group = document.getElementById('locations-group');
    const btn = document.querySelector('[data-toggle="locations-group"]');
    const label = document.querySelector(`label[for="${this.id}"]`);

    if (group) group.classList.add('collapsed');

    if (btn && label) {
      btn.textContent = `📍 ${label.textContent}`;
      btn.classList.add('selected');
    }
  });
});

document.querySelectorAll('.budget-input').forEach(input => {
  input.addEventListener('change', function(){
    const group = document.getElementById('budgets-group');
    const btn = document.querySelector('[data-toggle="budgets-group"]');
    const label = document.querySelector(`label[for="${this.id}"]`);

    if (group) group.classList.add('collapsed');

    if (btn && label) {
      btn.textContent = `💰 ${label.textContent}`;
      btn.classList.add('selected');
    }
  });
});
});
