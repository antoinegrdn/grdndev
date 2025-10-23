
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
