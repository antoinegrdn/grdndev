
  document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formArtisan');
    const fileInput = document.getElementById('images');

    form.addEventListener('submit', function (e) {
      // Vérifie si plus de 3 fichiers sont sélectionnés
      if (fileInput.files.length > 3) {
        alert('Vous ne pouvez envoyer que 3 images maximum.');
        e.preventDefault();
        return;
      }

      // Bootstrap validation intégrée
      if (!form.checkValidity()) {
        e.preventDefault();
        e.stopPropagation();
      }

      form.classList.add('was-validated');
    });
  });

  

document.getElementById("contactForm").addEventListener("submit", function(e) {
  // Exemple de validation personnalisée
  const email = document.getElementById("email").value;
  if (!email.includes("@")) {
    e.preventDefault();
    alert("Veuillez entrer un email valide.");
  }
});

  // Animation d'apparition au scroll
  document.addEventListener("DOMContentLoaded", function () {
    const elements = document.querySelectorAll(".animate-on-scroll");

    const observer = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add("fade-in");
        }
      });
    }, {
      threshold: 0.2
    });

    elements.forEach(el => observer.observe(el));
  });


  window.addEventListener('scroll', function () {
    const navbar = document.querySelector('.shadow-on-scroll');
    if (window.scrollY > 10) {
      navbar.classList.add('shadow-visible');
    } else {
      navbar.classList.remove('shadow-visible');
    }
  });

  document.addEventListener('DOMContentLoaded', function () {
  const navbarCollapse = document.getElementById('navbarNav');
  const bsCollapse = new bootstrap.Collapse(navbarCollapse, { toggle: false });

  document.querySelectorAll('#navbarNav .nav-link').forEach(function (navLink) {
    navLink.addEventListener('click', function () {
      // Si le menu est ouvert, on le ferme au clic sur un lien
      if (navbarCollapse.classList.contains('show')) {
        bsCollapse.hide();
      }
    });
  });
});
  
