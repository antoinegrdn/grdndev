<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../models/Program.php';

seo_meta('Inscription', 'Inscription au coaching et création de dossier client.', 'inscription.php');

$programs = Program::all();
$success = flash_get('success');
$error = flash_get('error');

if (is_post()) {
  csrf_verify();

  $name = trim((string)($_POST['name'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));
  $phone = trim((string)($_POST['phone'] ?? ''));
  $goal = trim((string)($_POST['goal'] ?? ''));
  $program_id = (int)($_POST['program_id'] ?? 0);

  if ($name === '' || $email === '' || $phone === '' || $goal === '' || $program_id <= 0) {
    flash_set('error', 'Merci de remplir tous les champs.');
    redirect(base_url('inscription.php'));
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash_set('error', 'Email invalide.');
    redirect(base_url('inscription.php'));
  }

  // On enregistre comme "lead" (simple) dans table leads
  $stmt = db()->prepare("INSERT INTO leads (name,email,phone,goal,program_id,created_at) VALUES (:n,:e,:p,:g,:pid,NOW())");
  $stmt->execute([':n'=>$name,':e'=>$email,':p'=>$phone,':g'=>$goal,':pid'=>$program_id]);

  // Email confirmation (simple)
  require_once __DIR__ . '/../services/Mailer.php';
  $subject = "Inscription reçue — " . APP_NAME;
  $html = "<h2>Merci $name !</h2><p>Ton inscription est bien enregistrée. Je te recontacte rapidement.</p>";
  Mailer::send($email, $subject, $html);
  Mailer::send(MAIL_ADMIN_EMAIL, "Nouvelle inscription — $name", "<p>Lead: ".e($name)." (".e($email).")</p>");

  flash_set('success', 'Inscription envoyée. Vérifie tes emails.');
  redirect(base_url('inscription.php'));
}
?>
<section class="section">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-lg-6">
        <h1 class="section-title display-6 mb-2">Inscription</h1>
        <p class="text-muted">Remplis le formulaire pour démarrer ton coaching.</p>

        <?php if ($success): ?>
          <div class="alert alert-success"><?php echo e($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form method="post" class="card card-dark p-4">
          <?php echo csrf_field(); ?>

          <div class="mb-3">
            <label class="form-label">Nom</label>
            <input class="form-control" name="name" required placeholder="Ton nom">
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input class="form-control" name="email" type="email" required placeholder="ton@email.com">
          </div>

          <div class="mb-3">
            <label class="form-label">Téléphone</label>
            <input class="form-control" name="phone" required placeholder="06...">
          </div>

          <div class="mb-3">
            <label class="form-label">Objectif</label>
            <textarea class="form-control" name="goal" rows="3" required placeholder="Perte de poids, prise de masse, perf..."></textarea>
          </div>

          <div class="mb-4">
            <label class="form-label">Programme</label>
            <select class="form-select" name="program_id" required>
              <option value="">Choisir…</option>
              <?php foreach ($programs as $p): ?>
                <option value="<?php echo (int)$p['id']; ?>"><?php echo e($p['title']); ?> — <?php echo e((string)$p['price_eur']); ?>€</option>
              <?php endforeach; ?>
            </select>
            <?php if (empty($programs)): ?>
              <div class="text-warning small mt-2">Crée d’abord des programmes dans l’admin.</div>
            <?php endif; ?>
          </div>

          <button class="btn btn-accent w-100" type="submit">Envoyer</button>
          <div class="text-muted small mt-3">En envoyant, tu acceptes d’être recontacté pour le coaching.</div>
        </form>
      </div>

      <div class="col-lg-6">
        <div class="card card-dark p-4">
          <h2 class="h5 fw-bold mb-2">Ce qui se passe ensuite</h2>
          <ol class="text-muted mb-0">
            <li>Je valide tes infos (objectif + niveau)</li>
            <li>Je te propose un créneau</li>
            <li>On démarre avec un plan clair</li>
          </ol>
        </div>

        <div class="card card-dark p-4 mt-4">
          <h2 class="h5 fw-bold mb-2">Ou réserve directement</h2>
          <p class="text-muted mb-3">Si tu veux un premier échange rapide.</p>
          <a class="btn btn-outline-light" href="<?php echo e(base_url('reserver.php')); ?>">Réserver une séance</a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
