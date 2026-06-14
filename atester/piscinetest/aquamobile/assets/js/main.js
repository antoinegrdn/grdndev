/**
 * AquaMobile — JavaScript principal
 * Gère : navbar au scroll, smooth scroll, soumission AJAX du formulaire RDV
 */

'use strict';

/* ================================================================
   NAVBAR — devient opaque après 80px de scroll
================================================================ */
(function () {
    const nav = document.getElementById('mainNav');
    if (!nav) return;

    function updateNav() {
        if (window.scrollY > 80) {
            nav.classList.add('nav-scrolled');
        } else {
            nav.classList.remove('nav-scrolled');
        }
    }

    window.addEventListener('scroll', updateNav, { passive: true });
    updateNav(); // Appel initial au cas où la page est déjà scrollée
})();


/* ================================================================
   SMOOTH SCROLL — ferme le menu mobile après un clic sur un lien ancre
================================================================ */
(function () {
    document.querySelectorAll('a[href^="#"]').forEach(function (link) {
        link.addEventListener('click', function () {
            // Fermer le menu navbar Bootstrap sur mobile
            const navMenu = document.getElementById('navMenu');
            if (navMenu && navMenu.classList.contains('show')) {
                const bsCollapse = bootstrap.Collapse.getInstance(navMenu);
                if (bsCollapse) bsCollapse.hide();
            }
        });
    });
})();


/* ================================================================
   FORMULAIRE RDV — soumission AJAX avec feedback visuel
================================================================ */
(function () {
    const form          = document.getElementById('rdvForm');
    const submitBtn     = document.getElementById('submitBtn');
    const submitText    = document.getElementById('submitText');
    const submitSpinner = document.getElementById('submitSpinner');
    const alertSuccess  = document.getElementById('formSuccess');
    const alertError    = document.getElementById('formError');
    const msgSuccess    = document.getElementById('formSuccessMsg');
    const msgError      = document.getElementById('formErrorMsg');

    if (!form) return; // Le formulaire n'existe pas sur cette page

    /* ---- Helpers ---- */
    function showSuccess(message) {
        msgSuccess.textContent = message;
        alertSuccess.classList.remove('d-none');
        alertError.classList.add('d-none');
        // Scroll vers le message de succès
        alertSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function showError(message) {
        msgError.textContent = message;
        alertError.classList.remove('d-none');
        alertSuccess.classList.add('d-none');
        alertError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function setLoading(loading) {
        submitBtn.disabled = loading;
        submitText.classList.toggle('d-none', loading);
        submitSpinner.classList.toggle('d-none', !loading);
    }

    /* ---- Validation côté client (légère) ---- */
    function validateForm(data) {
        const required = ['first_name', 'last_name', 'phone', 'email', 'address', 'service'];
        for (const field of required) {
            if (!data.get(field) || data.get(field).trim() === '') {
                return 'Veuillez remplir tous les champs obligatoires (*).';
            }
        }
        // Validation email basique
        const email = data.get('email');
        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            return 'Veuillez saisir une adresse email valide.';
        }
        return null; // Pas d'erreur
    }

    /* ---- Soumission ---- */
    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        // Cacher les anciens messages
        alertSuccess.classList.add('d-none');
        alertError.classList.add('d-none');

        const formData = new FormData(form);

        // Validation client
        const clientError = validateForm(formData);
        if (clientError) {
            showError(clientError);
            return;
        }

        // Passer en mode chargement
        setLoading(true);

        try {
            const response = await fetch('send_appointment.php', {
                method: 'POST',
                body:   formData,
            });

            let data;
            try {
                data = await response.json();
            } catch {
                throw new Error('Réponse inattendue du serveur. Veuillez réessayer.');
            }

            if (response.ok && data.success) {
                showSuccess(data.message || 'Votre demande a bien été envoyée !');
                form.reset(); // Vider le formulaire après succès
            } else {
                showError(data.message || 'Une erreur s\'est produite. Veuillez réessayer.');
            }

        } catch (err) {
            showError(err.message || 'Impossible de joindre le serveur. Vérifiez votre connexion.');
        } finally {
            setLoading(false);
        }
    });
})();
