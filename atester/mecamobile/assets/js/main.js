/**
 * MecaMobile — main.js
 * Validation client, scroll fluide, UX formulaire
 */

'use strict';

/* ============================================================
   SCROLL FLUIDE pour les liens ancre
============================================================ */
document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
  anchor.addEventListener('click', function (e) {
    var target = document.querySelector(this.getAttribute('href'));
    if (!target) return;

    e.preventDefault();

    var headerHeight = document.getElementById('header')
      ? document.getElementById('header').offsetHeight
      : 70;

    var targetPos = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 8;

    window.scrollTo({ top: targetPos, behavior: 'smooth' });
  });
});

/* ============================================================
   FERMETURE AUTOMATIQUE DU MENU MOBILE APRÈS UN CLIC
============================================================ */
(function () {
  var navMenu = document.getElementById('navMenu');
  if (!navMenu) return;

  navMenu.querySelectorAll('.nav-link').forEach(function (link) {
    link.addEventListener('click', function () {
      var bsCollapse = bootstrap.Collapse.getInstance(navMenu);
      if (bsCollapse) {
        bsCollapse.hide();
      }
    });
  });
})();

/* ============================================================
   HEADER : effet fond au scroll
============================================================ */
(function () {
  var header = document.getElementById('header');
  if (!header) return;

  function onScroll() {
    if (window.scrollY > 50) {
      header.style.background = 'rgba(13,13,13,1)';
    } else {
      header.style.background = 'rgba(13,13,13,.96)';
    }
  }

  window.addEventListener('scroll', onScroll, { passive: true });
})();

/* ============================================================
   VALIDATION CLIENT DU FORMULAIRE
============================================================ */
(function () {
  var form      = document.getElementById('appointmentForm');
  var submitBtn = document.getElementById('submitBtn');
  if (!form) return;

  /* ---- Helper : marque un champ valide ou invalide ---- */
  function setValidity(field, valid, message) {
    if (valid) {
      field.classList.remove('is-invalid');
      field.classList.add('is-valid');
    } else {
      field.classList.remove('is-valid');
      field.classList.add('is-invalid');
      var fb = field.parentElement.querySelector('.invalid-feedback');
      if (fb && message) fb.textContent = message;
    }
    return valid;
  }

  /* ---- Validation d'un champ individuel ---- */
  function validateField(field) {
    var val = field.value.trim();

    // Champ requis vide
    if (field.hasAttribute('required') && val === '') {
      return setValidity(field, false, 'Ce champ est obligatoire.');
    }

    // Email
    if (field.type === 'email' && val !== '') {
      var emailRx = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
      if (!emailRx.test(val)) {
        return setValidity(field, false, 'Adresse email invalide.');
      }
    }

    // Date : doit être demain ou plus tard
    if (field.type === 'date' && val !== '') {
      var today = new Date();
      today.setHours(0, 0, 0, 0);
      var chosen = new Date(val);
      if (chosen <= today) {
        return setValidity(field, false, 'Veuillez choisir une date à partir de demain.');
      }
    }

    // Select : valeur non vide
    if (field.tagName === 'SELECT' && val === '') {
      return setValidity(field, false, 'Veuillez sélectionner une option.');
    }

    return setValidity(field, true);
  }

  /* ---- Validation en temps réel (blur + change) ---- */
  form.querySelectorAll('input, select, textarea').forEach(function (field) {
    field.addEventListener('blur', function () { validateField(field); });
    field.addEventListener('input', function () {
      if (field.classList.contains('is-invalid')) validateField(field);
    });
    field.addEventListener('change', function () { validateField(field); });
  });

  /* ---- Validation complète à la soumission ---- */
  form.addEventListener('submit', function (e) {
    var allValid = true;

    form.querySelectorAll('input[required], select[required], textarea[required]').forEach(function (field) {
      if (!validateField(field)) allValid = false;
    });

    if (!allValid) {
      e.preventDefault();
      // Scroll vers le premier champ invalide
      var firstInvalid = form.querySelector('.is-invalid');
      if (firstInvalid) {
        var headerHeight = document.getElementById('header')
          ? document.getElementById('header').offsetHeight
          : 70;
        var pos = firstInvalid.getBoundingClientRect().top + window.pageYOffset - headerHeight - 16;
        window.scrollTo({ top: pos, behavior: 'smooth' });
        firstInvalid.focus();
      }
      return;
    }

    // Confirmation avant envoi
    var service        = document.getElementById('service').value;
    var dateSouhaitee  = document.getElementById('date_souhaitee').value;
    var dateDisplay    = dateSouhaitee
      ? new Date(dateSouhaitee).toLocaleDateString('fr-FR', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })
      : '–';

    var confirmed = window.confirm(
      'Récapitulatif de votre demande :\n\n'
      + '• Service : ' + service + '\n'
      + '• Date : ' + dateDisplay + '\n\n'
      + 'Confirmez-vous l\'envoi de votre demande de rendez-vous ?'
    );

    if (!confirmed) {
      e.preventDefault();
      return;
    }

    // Désactive le bouton pour éviter le double envoi
    if (submitBtn) {
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>Envoi en cours…';
    }
  });
})();

/* ============================================================
   DATE MINIMUM : bloque les dates passées
============================================================ */
(function () {
  var dateInput = document.getElementById('date_souhaitee');
  if (!dateInput) return;

  var tomorrow = new Date();
  tomorrow.setDate(tomorrow.getDate() + 1);
  var y = tomorrow.getFullYear();
  var m = String(tomorrow.getMonth() + 1).padStart(2, '0');
  var d = String(tomorrow.getDate()).padStart(2, '0');
  dateInput.setAttribute('min', y + '-' + m + '-' + d);
})();

/* ============================================================
   ANIMATION D'ENTRÉE DES CARTES (IntersectionObserver)
============================================================ */
(function () {
  if (!window.IntersectionObserver) return;

  var cards = document.querySelectorAll('.service-card, .argument-card, .contact-card, .price-table');

  cards.forEach(function (card) {
    card.style.opacity  = '0';
    card.style.transform = 'translateY(24px)';
    card.style.transition = 'opacity .5s ease, transform .5s ease';
  });

  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        entry.target.style.opacity  = '1';
        entry.target.style.transform = 'translateY(0)';
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  cards.forEach(function (card) { observer.observe(card); });
})();

/* ============================================================
   FERMETURE AUTO DES ALERTES FLASH (après 6 secondes)
============================================================ */
(function () {
  document.querySelectorAll('.flash-alert').forEach(function (alert) {
    setTimeout(function () {
      var bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
      if (bsAlert) bsAlert.close();
    }, 6000);
  });
})();

/* ============================================================
   BACK-OFFICE ADMIN
============================================================ */

/* ---- Auto-submit des selects de filtre (statut / service) ---- */
(function () {
  var filterForm = document.getElementById('filterForm');
  if (!filterForm) return;

  filterForm.querySelectorAll('.admin-filter-select').forEach(function (select) {
    select.addEventListener('change', function () {
      filterForm.submit();
    });
  });
})();

/* ---- Confirmation avant déconnexion ---- */
(function () {
  document.querySelectorAll('.admin-logout-link').forEach(function (link) {
    link.addEventListener('click', function (e) {
      if (!confirm('Voulez-vous vous déconnecter de l\'espace admin ?')) {
        e.preventDefault();
      }
    });
  });
})();

/* ---- Fermeture auto des alertes admin Bootstrap (5 secondes) ---- */
(function () {
  document.querySelectorAll('.alert.alert-dismissible').forEach(function (alertEl) {
    // Seulement sur les pages admin (pas de .flash-alert sur le front)
    if (alertEl.classList.contains('flash-alert')) return;
    setTimeout(function () {
      var instance = bootstrap.Alert.getOrCreateInstance(alertEl);
      if (instance) instance.close();
    }, 5000);
  });
})();

/* ---- Confirmation avant mise à jour du statut ---- */
(function () {
  var updateForm = document.getElementById('updateForm');
  if (!updateForm) return;

  var statusLabels = {
    'new':       'Nouveau',
    'contacted': 'Contacté',
    'confirmed': 'Confirmé',
    'cancelled': 'Annulé',
    'done':      'Terminé'
  };

  updateForm.addEventListener('submit', function (e) {
    var statusSelect = document.getElementById('admin_status');
    if (!statusSelect) return;

    var selected = statusSelect.value;
    var label    = statusLabels[selected] || selected;

    if (!confirm('Confirmer la mise à jour du statut en "' + label + '" ?')) {
      e.preventDefault();
    }
  });
})();
