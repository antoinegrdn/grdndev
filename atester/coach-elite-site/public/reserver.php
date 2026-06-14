<?php
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../models/Program.php';
require_once __DIR__ . '/../models/Reservation.php';

seo_meta('Réserver', 'Réservation de séance : date, heure et confirmation email.', 'reserver.php');

$programs = Program::all();
$success = flash_get('success');
$error = flash_get('error');

$pref_time = (string)($_GET['pref_time'] ?? '');
$program_id_pref = (int)($_GET['program_id'] ?? 0);

if (is_post()) {
  csrf_verify();

  $name = trim((string)($_POST['name'] ?? ''));
  $email = trim((string)($_POST['email'] ?? ''));
  $phone = trim((string)($_POST['phone'] ?? ''));
  $program_id = (int)($_POST['program_id'] ?? 0);
  $session_type = trim((string)($_POST['session_type'] ?? 'Salle'));
  $date = trim((string)($_POST['reserved_date'] ?? ''));
  $time = trim((string)($_POST['reserved_time'] ?? ''));

  if ($name === '' || $email === '' || $phone === '' || $program_id <= 0 || $date === '' || $time === '') {
    flash_set('error', 'Merci de remplir tous les champs.');
    redirect(base_url('reserver.php'));
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    flash_set('error', 'Email invalide.');
    redirect(base_url('reserver.php'));
  }

  $rid = Reservation::create([
    'name'=>$name,
    'email'=>$email,
    'phone'=>$phone,
    'program_id'=>$program_id,
    'session_type'=>$session_type,
    'reserved_date'=>$date,
    'reserved_time'=>$time,
  ]);

  require_once __DIR__ . '/../services/Mailer.php';
  $p = Program::find($program_id);
  $pTitle = $p ? $p['title'] : 'Programme';

  $subject = "Confirmation de réservation — " . APP_NAME;
  $html = "<h2>Réservation confirmée (en attente de validation)</h2>
           <p><strong>Nom :</strong> ".e($name)."</p>
           <p><strong>Programme :</strong> ".e((string)$pTitle)."</p>
           <p><strong>Date :</strong> ".e($date)." à ".e($time)."</p>
           <p><strong>Type :</strong> ".e($session_type)."</p>
           <p>Référence : #".(int)$rid."</p>";

  Mailer::send($email, $subject, $html);
  Mailer::send(MAIL_ADMIN_EMAIL, "Nouvelle réservation #$rid", $html);

  flash_set('success', 'Réservation envoyée. Tu as reçu un email de confirmation.');
  redirect(base_url('reserver.php'));
}
?>
<section class="section">
  <div class="container">
    <div class="row g-4 align-items-start">
      <div class="col-lg-6">
        <h1 class="section-title display-6 mb-2">Réserver une séance</h1>
        <p class="text-muted">Choisis un programme, une date et une heure.</p>

        <?php if ($success): ?>
          <div class="alert alert-success"><?php echo e($success); ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
          <div class="alert alert-danger"><?php echo e($error); ?></div>
        <?php endif; ?>

        <form method="post" class="card card-dark p-4">
          <?php echo csrf_field(); ?>

          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label">Nom</label>
              <input class="form-control" name="name" required placeholder="Ton nom">
            </div>
            <div class="col-md-6">
              <label class="form-label">Téléphone</label>
              <input class="form-control" name="phone" required placeholder="06...">
            </div>
            <div class="col-12">
              <label class="form-label">Email</label>
              <input class="form-control" name="email" type="email" required placeholder="ton@email.com">
            </div>

            <div class="col-12">
              <label class="form-label">Programme</label>
              <select class="form-select" name="program_id" required>
                <option value="">Choisir…</option>
                <?php foreach ($programs as $p): ?>
                  <option value="<?php echo (int)$p['id']; ?>" <?php echo ((int)$p['id']===$program_id_pref) ? 'selected' : ''; ?>>
                    <?php echo e($p['title']); ?> — <?php echo e((string)$p['price_eur']); ?>€
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Type de séance</label>
              <select class="form-select" name="session_type">
                <option value="Salle">Salle</option>
                <option value="Extérieur">Extérieur</option>
                <option value="Visio">Visio</option>
              </select>
            </div>

            <div class="col-md-6">
              <label class="form-label">Date</label>
              <input class="form-control" name="reserved_date" type="date" required>
            </div>

            <div class="col-md-6">
              <label class="form-label">Heure</label>
              <input class="form-control" name="reserved_time" type="time" required value="<?php echo e($pref_time); ?>">
            </div>

            <div class="col-12">
              <button class="btn btn-accent w-100" type="submit">Confirmer</button>
              <div class="text-muted small mt-3">Une validation finale peut être faite côté coach via l’admin.</div>
            </div>
          </div>
        </form>
      </div>

      <div class="col-lg-6">
        <div class="card card-dark p-4">
          <h2 class="h5 fw-bold mb-2">Adresse</h2>
          <p class="text-muted mb-3">Ajoute ta vraie adresse dans l’iframe Google Maps.</p>
          <div class="ratio ratio-16x9">
            <iframe
              src="https://www.google.com/maps?q=Cagnes-sur-Mer&output=embed"
              loading="lazy"
              referrerpolicy="no-referrer-when-downgrade"></iframe>
          </div>
        </div>

        <div class="card card-dark p-4 mt-4">
          <h2 class="h5 fw-bold mb-2">Besoin d’un avis rapide ?</h2>
          <p class="text-muted mb-3">WhatsApp : réponse rapide.</p>
          <a class="btn btn-outline-light" href="https://wa.me/33600000000" target="_blank" rel="noopener">
            Ouvrir WhatsApp
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
