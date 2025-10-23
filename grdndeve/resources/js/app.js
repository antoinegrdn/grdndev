import './bootstrap';


document.addEventListener("DOMContentLoaded", function() {
  const elements = document.querySelectorAll('.animate-on-scroll');

  function handleScroll() {
    const windowBottom = window.innerHeight + window.scrollY;

    elements.forEach(el => {
      const elementTop = el.offsetTop;

      if (windowBottom > elementTop + 50) { // +50 pour déclencher un peu avant
        el.classList.add('fade-in');
      }
    });
  }

  window.addEventListener('scroll', handleScroll);
  handleScroll(); // pour les éléments déjà visibles au chargement
});

