<?php
/**
 * Navigation latérale du back-office.
 * Ce fichier est inclus dans toutes les pages admin.
 *
 * La variable $currentPage doit être définie avant l'inclusion
 * pour mettre en évidence le lien actif.
 * Ex: $currentPage = 'dashboard';
 */

// Déterminer la page active si non définie
$currentPage = $currentPage ?? '';

// Helper : retourne la classe "active" si la page correspond
function navClass(string $page, string $current): string {
    return $page === $current ? 'nav-link active' : 'nav-link';
}
?>
<!-- Barre de navigation latérale (sidebar) -->
<nav id="sidebar" class="d-flex flex-column p-3 text-white" style="
    width: 250px;
    min-height: 100vh;
    background: linear-gradient(180deg, #0d3a6e 0%, #0d6efd 100%);
    position: fixed;
    top: 0;
    left: 0;
    z-index: 100;
    overflow-y: auto;
">
    <!-- Logo -->
    <a href="dashboard.php" class="d-flex align-items-center gap-2 mb-4 text-white text-decoration-none">
        <i class="bi bi-droplet-fill fs-3 text-info"></i>
        <span class="fw-bold fs-5">AquaMobile</span>
    </a>

    <hr class="border-white border-opacity-25">

    <!-- Info admin connecté -->
    <div class="d-flex align-items-center gap-2 mb-3">
        <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center"
             style="width:36px;height:36px;flex-shrink:0;">
            <i class="bi bi-person-fill text-white"></i>
        </div>
        <div class="overflow-hidden">
            <div class="fw-semibold small text-truncate">
                <?= htmlspecialchars($_SESSION['admin_name'] ?? 'Admin') ?>
            </div>
            <div class="text-white-50 small text-truncate">
                <?= htmlspecialchars($_SESSION['admin_email'] ?? '') ?>
            </div>
        </div>
    </div>

    <hr class="border-white border-opacity-25">

    <!-- Liens de navigation -->
    <ul class="nav nav-pills flex-column gap-1 mb-auto">
        <li>
            <a href="dashboard.php" class="<?= navClass('dashboard', $currentPage) ?> text-white px-3 py-2 rounded-3">
                <i class="bi bi-speedometer2 me-2"></i>Tableau de bord
            </a>
        </li>
        <li>
            <a href="appointments.php" class="<?= navClass('appointments', $currentPage) ?> text-white px-3 py-2 rounded-3">
                <i class="bi bi-calendar-check me-2"></i>Rendez-vous
                <?php
                // Afficher le nombre de nouveaux RDV
                if (function_exists('getDB')) {
                    $nb = (int) getDB()->query("SELECT COUNT(*) FROM appointments WHERE status='new'")->fetchColumn();
                    if ($nb > 0) {
                        echo '<span class="badge bg-warning text-dark ms-auto float-end">' . $nb . '</span>';
                    }
                }
                ?>
            </a>
        </li>
        <li>
            <a href="clients.php" class="<?= navClass('clients', $currentPage) ?> text-white px-3 py-2 rounded-3">
                <i class="bi bi-people me-2"></i>Clients
            </a>
        </li>
    </ul>

    <hr class="border-white border-opacity-25">

    <!-- Liens secondaires -->
    <ul class="nav nav-pills flex-column gap-1">
        <li>
            <a href="../index.php" target="_blank" class="nav-link text-white px-3 py-2 rounded-3">
                <i class="bi bi-house me-2"></i>Voir le site
            </a>
        </li>
        <li>
            <a href="logout.php" class="nav-link text-white px-3 py-2 rounded-3"
               onclick="return confirm('Voulez-vous vraiment vous déconnecter ?')">
                <i class="bi bi-box-arrow-right me-2"></i>Déconnexion
            </a>
        </li>
    </ul>
</nav>

<!-- Overlay pour mobile (ferme le menu en cliquant à côté) -->
<div id="sidebarOverlay" class="d-none d-lg-none position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
     style="z-index:99;" onclick="toggleSidebar()"></div>

<!-- Bouton hamburger (visible sur mobile) -->
<button id="sidebarToggle" class="btn btn-primary d-lg-none position-fixed"
        style="top:10px;left:10px;z-index:200;border-radius:8px;"
        onclick="toggleSidebar()">
    <i class="bi bi-list fs-5"></i>
</button>
