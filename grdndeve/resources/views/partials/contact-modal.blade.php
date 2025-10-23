
<section class="py-5">
  <div class="container text-center">

        @if(session('success'))
          <div class="alert alert-success mt-3">
              {{ session('success') }}
          </div>
        @endif

    <!-- Bouton pour ouvrir la modale -->
    <button type="button" class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#formModal">
      Formulaire de contact
    </button>

    <!-- Modale -->
    <div class="modal fade" id="formModal" tabindex="-1" aria-labelledby="formModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-lg">
        <div class="modal-content">
          <form class="font-form" method="POST" action="{{ route('contact.send') }}">
          @csrf

            <div class="modal-header">
              <h5 class="modal-title" id="formModalLabel">Formulaire de contact</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
            </div>

            <div class="modal-body">
              <div class="mb-3">
                <label for="name" class="form-label">Nom</label>
                <input type="text" class="form-control border-form" id="name" name="name" required>
              </div>
              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="email" class="form-control border-form" id="email" name="email" required>
              </div>
              <div class="mb-3">
                <label for="message" class="form-label">Message</label>
                <textarea class="form-control border-form" id="message" name="message" rows="4" required></textarea>
              </div>
            </div>

            <div class="modal-footer">
              <button type="submit" class="btn btn-accent">Envoyer</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
