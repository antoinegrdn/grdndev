$email = trim($_POST['email']); // Adresse e-mail de l'utilisateur
$password = trim($_POST['password']); // Mot de passe de l'utilisateur
$confirm_password = trim($_POST['confirm_password']); // Confirmation du mot de passe
$hashed_password = password_hash($password, PASSWORD_DEFAULT); // Mot de passe hashé pour stockage

table users avec au minimum les champs :

id (clé primaire)

email (unique)

password (hashé)

role (par exemple : admin, utilisateur)

colocation_id (foreign key vers la table colocations)

$email = trim($_POST['email']); // Email saisi par l'utilisateur
$password = trim($_POST['password']); // Mot de passe saisi
$stmt = $conn->prepare("SELECT id, password, colocation_id FROM users WHERE email = ?");

$_SESSION['user_id'] = $user_id;
$_SESSION['email'] = $email;
$_SESSION['colocation_id'] = $colocation_id;

$title = $_POST['title']; // Nom de la dépense
$amount = $_POST['amount']; // Montant
$date = $_POST['date']; // Date de la dépense
$shared_with = $_POST['shared_with']; // Tableau des utilisateurs impliqués (IDs)

$invited_email = $_POST['email']; // Email du futur utilisateur invité
$colocation_id = $_SESSION['colocation_id']; // Colocation actuelle de l'invitant
$token = bin2hex(random_bytes(16)); // Jeton unique d'invitation

$colocation_id = $_SESSION['colocation_id'];
