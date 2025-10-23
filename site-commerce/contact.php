<?php 
session_start();
include 'includes/db.php';
include 'includes/header.php'; ?>

<div class="content container my-5">
    <h2 class="text-center text-success mb-4">Contactez-nous</h2>
    <div class="row justify-content-center">
        <div class="col-md-8">
            <form action="send_message.php" method="POST">
                <div class="mb-3">
                    <label for="name" class="form-label-perso">Nom</label>
                    <input type="text" class="form-control" id="name" name="name" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label-perso">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>

                <div class="mb-3">
                    <label for="message" class="form-label-perso">Message</label>
                    <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                </div>

                <input type="text" name="botcheck" style="display:none;">

                <button type="submit" class="btn btn-success w-100">Envoyer</button>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
