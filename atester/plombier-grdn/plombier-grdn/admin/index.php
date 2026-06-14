<?php
require_once __DIR__ . '/../src/bootstrap.php';

/**
 * Si tu veux une démo publique, commente la ligne auth_require().
 * Sinon, laisse-la.
 */
auth_require();

// Fallback si auth_is_demo() n'existe pas (évite page blanche)
$isDemo = function_exists('auth_is_demo') ? (bool)auth_is_demo() : false;

/**
 * Helpers UI
 */
function badge_intervention_status(string $s): string {
  return match ($s) {
    'a_faire'   => 'badge bg-primary-subtle text-primary',
    'en_cours'  => 'badge bg-warning-subtle text-warning',
    'terminee'  => 'badge bg-success-subtle text-success',
    'annulee'   => 'badge bg-secondary-subtle text-secondary',
    default     => 'badge bg-secondary-subtle text-secondary',
  };
}
function label_intervention_status(string $s): string {
  return match ($s) {
    'a_faire'  => 'À faire',
    'en_cours' => 'En cours',
    'terminee' => 'Terminée',
    'annulee'  => 'Annulée',
    default    => $s,
  };
}
function badge_lead_status(string $s): string {
  return match ($s) {
    'nouveau'      => 'badge bg-primary-subtle text-primary',
    'rappele'      => 'badge bg-warning-subtle text-warning',
    'devis_envoye' => 'badge bg-info-subtle text-info',
    'gagne'        => 'badge bg-success-subtle text-success',
    'perdu'        => 'badge bg-secondary-subtle text-secondary',
    default        => 'badge bg-secondary-subtle text-secondary',
  };
}
function label_lead_status(string $s): string {
  // UI: on renomme gagné/perdu (sans toucher DB)
  return match ($s) {
    'nouveau'      => 'Nouveau',
    'rappele'      => 'Rappelé',
    'devis_envoye' => 'Devis envoyé',
    'gagne'        => 'Converti',
    'perdu'        => 'Sans suite',
    default        => $s,
  };
}

// KPIs
$kpi_leads_new = (int)db()->query("SELECT COUNT(*) c FROM leads WHERE status='nouveau'")->fetch()['c'];
$kpi_clients   = (int)db()->query("SELECT COUNT(*) c FROM clients WHERE is_archived=0")->fetch()['c'];
$kpi_next      = (int)db()->query("SELECT COUNT(*) c FROM interventions WHERE scheduled_at >= NOW() AND status IN ('a_faire','en_cours')")->fetch()['c'];
$kpi_quotes    = (int)db()->query("SELECT COUNT(*) c FROM quotes")->fetch()['c'];

// Dernières demandes (leads)
$latestLeads = db()->query("
  SELECT id, name, phone, email, city, status, created_at, message
  FROM leads
  ORDER BY created_at DESC
  LIMIT 5
")->fetchAll();

// Prochaines interventions
$next = db()->query("
  SELECT i.*, c.firstname, c.lastname
  FROM interventions i
  LEFT JOIN clients c ON c.id=i.client_id
  WHERE i.scheduled_at >= NOW()
  ORDER BY i.scheduled_at ASC
  LIMIT 5
")->fetchAll();

require_once __DIR__ . '/../src/layout/admin_header.php';
require_once __DIR__ . '/../src/layout/admin_sidebar.php';
?>

<?php if ($isDemo): ?>
  <div class="alert alert-info py-2 mb-3">
    <strong>Mode démo :</strong> consultation uniquement. Les actions de modification sont désactivées.
  </div>
<?php endif; ?>

<!-- Bandeau “c’est quoi” + CTA -->
<div class="card card-soft p-4 alert alert-danger">
  <h1 class="h4 fw-bold mb-1">Espace de gestion artisan (démo)</h1>
  <div class="text-muted">
    Un exemple de tableau de bord pour suivre les demandes clients, gérer les devis et planifier les interventions.
  </div>

  <hr class="hr-soft my-3">

  <div class="fw-semibold mb-2">Extensions possibles (sur-mesure)</div>
    <ul class="mb-0 text-muted">
      <li>Envoi de devis et factures par email</li>
      <li>Suivi du chiffre d’affaires et estimation des cotisations</li>
      <li>Planning des équipes (employés / sous-traitants)</li>
      <li>Calendrier partagé et rappels</li>
      <li>Modules à la carte selon votre activité</li>
    </ul>
  </div>

    <div class="d-flex gap-2">
      <a class="btn btn-primary btn-sm" href="mailto:contact@grdndev.fr">
        Demander ce système
      </a>
      <a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('public/index.php')) ?>">
        Voir le site public
      </a>
    </div>
  </div>
</div>

<!-- Accès rapides -->
<div class="row g-3 mb-3">
  <div class="col-md-3">
    <a class="card card-soft p-4 text-decoration-none" href="<?= e(base_url('admin/leads/index.php')) ?>">
      <div class="text-muted small">Nouvelles demandes</div>
      <div class="display-6 fw-bold"><?= e((string)$kpi_leads_new) ?></div>
      <div class="text-muted small mt-1">Ouvrir les demandes</div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="card card-soft p-4 text-decoration-none" href="<?= e(base_url('admin/clients/index.php')) ?>">
      <div class="text-muted small">Clients actifs</div>
      <div class="display-6 fw-bold"><?= e((string)$kpi_clients) ?></div>
      <div class="text-muted small mt-1">Ouvrir les clients</div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="card card-soft p-4 text-decoration-none" href="<?= e(base_url('admin/interventions/index.php')) ?>">
      <div class="text-muted small">Interventions à venir</div>
      <div class="display-6 fw-bold"><?= e((string)$kpi_next) ?></div>
      <div class="text-muted small mt-1">Ouvrir le planning</div>
    </a>
  </div>
  <div class="col-md-3">
    <a class="card card-soft p-4 text-decoration-none" href="<?= e(base_url('admin/devis/index.php')) ?>">
      <div class="text-muted small">Devis</div>
      <div class="display-6 fw-bold"><?= e((string)$kpi_quotes) ?></div>
      <div class="text-muted small mt-1">Ouvrir les devis</div>
    </a>
  </div>
</div>

<div class="row g-3">
  <!-- Dernières demandes -->
  <div class="col-lg-6">
    <div class="card card-soft p-4 h-100">
      <div class="d-flex justify-content-between align-items-center">
        <div class="fw-semibold">Dernières demandes</div>
        <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('admin/leads/index.php')) ?>">Voir tout</a>
      </div>

      <div class="table-responsive mt-3">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Contact</th>
              <th style="width:160px;">Statut</th>
              <th style="width:170px;">Date</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($latestLeads as $l): ?>
              <tr>
                <td>
                  <div class="fw-semibold"><?= e((string)$l['name']) ?></div>
                  <div class="text-muted small">
                    <?= e((string)($l['city'] ?? '')) ?>
                    <?php if (!empty($l['phone'])): ?> • <?= e((string)$l['phone']) ?><?php endif; ?>
                  </div>
                  <div class="text-muted small text-truncate" style="max-width:420px;">
                    <?= e((string)$l['message']) ?>
                  </div>
                </td>
                <td>
                  <span class="<?= e(badge_lead_status((string)$l['status'])) ?>">
                    <?= e(label_lead_status((string)$l['status'])) ?>
                  </span>
                </td>
                <td class="text-muted small"><?= e((string)$l['created_at']) ?></td>
              </tr>
            <?php endforeach; ?>

            <?php if (!$latestLeads): ?>
              <tr><td colspan="3" class="text-muted">Aucune demande.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Prochaines interventions -->
  <div class="col-lg-6">
    <div class="card card-soft p-4 h-100">
      <div class="d-flex justify-content-between align-items-center">
        <div class="fw-semibold">Prochaines interventions</div>
        <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('admin/interventions/index.php')) ?>">Voir tout</a>
      </div>

      <div class="table-responsive mt-3">
        <table class="table align-middle mb-0">
          <thead>
            <tr>
              <th>Date</th>
              <th>Client</th>
              <th>Type</th>
              <th style="width:140px;">Statut</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($next as $r): ?>
              <tr>
                <td class="text-muted small"><?= e((string)$r['scheduled_at']) ?></td>
                <td><?= e(trim(($r['firstname'] ?? '').' '.($r['lastname'] ?? ''))) ?></td>
                <td class="text-muted"><?= e((string)$r['type']) ?></td>
                <td>
                  <span class="<?= e(badge_intervention_status((string)$r['status'])) ?>">
                    <?= e(label_intervention_status((string)$r['status'])) ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>

            <?php if (!$next): ?>
              <tr><td colspan="4" class="text-muted">Aucune intervention planifiée.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="text-muted small mt-3">
        Conseil : un artisan peut planifier ses interventions et garder l’historique (démo).
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/../src/layout/admin_footer.php'; ?>
