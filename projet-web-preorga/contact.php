<?php include('includes/header.php'); ?>

<main class="container py-5">
  <h1 class="text-warning mb-4">Contactez-nous</h1>

  <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">Votre message a été envoyé avec succès.</div>
  <?php elseif (isset($_GET['error'])): ?>
    <div class="alert alert-danger">Une erreur est survenue. Merci de réessayer.</div>
  <?php endif; ?>

  <form action="send_mail.php" method="POST" class="bg-black p-4 rounded border border-warning">
    <div class="mb-3">
      <label for="name" class="form-label text-warning">Nom</label>
      <input type="text" class="form-control bg-dark text-white border-warning" id="name" name="name" required>
    </div>
    <div class="mb-3">
      <label for="email" class="form-label text-warning">Email</label>
      <input type="email" class="form-control bg-dark text-white border-warning" id="email" name="email" required>
    </div>
    <div class="mb-3">
      <label for="message" class="form-label text-warning">Message</label>
      <textarea class="form-control bg-dark text-white border-warning" id="message" name="message" rows="5" required></textarea>
    </div>
    <button type="submit" class="btn btn-warning">Envoyer</button>
  </form>
</main>

<?php include('includes/footer.php'); ?>
