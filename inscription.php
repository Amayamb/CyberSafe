<?php
require_once 'database.php';
require_once 'functions.php';

demarrerSession();

$erreurs = [];
$nom = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifierTokenCSRF();

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['confirmation'] ?? '';

    if (strlen($nom) < 2) {
        $erreurs[] = "Le nom doit contenir au moins 2 caractères.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse email invalide.";
    }

    if (strlen($motDePasse) < 8) {
        $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if ($motDePasse !== $confirmation) {
        $erreurs[] = "Les mots de passe ne correspondent pas.";
    }

    $stmt = $pdo->prepare(
        "SELECT id FROM utilisateurs WHERE email = :email"
    );
    $stmt->execute(['email' => $email]);

    if ($stmt->fetch()) {
        $erreurs[] = "Cette adresse email est déjà utilisée.";
    }

    if (empty($erreurs)) {

        $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare(
            "INSERT INTO utilisateurs (nom, email, mot_de_passe, role)
             VALUES (:nom, :email, :mot_de_passe, 'utilisateur')"
        );

        $stmt->execute([
            'nom' => $nom,
            'email' => $email,
            'mot_de_passe' => $hash
        ]);

        definirFlash('succes', 'Votre compte a été créé. Vous pouvez vous connecter.');

        header('Location: connexion.php');
        exit;
    }
}

include 'includes/header.php';
?>

<main class="auth-container">

    <h2>Créer un compte CyberSafe</h2>

    <?php foreach ($erreurs as $erreur) { ?>
        <p class="erreur"><?php echo e($erreur); ?></p>
    <?php } ?>

    <form method="POST" action="inscription.php">

        <input type="hidden" name="csrf_token"
               value="<?php echo e(genererTokenCSRF()); ?>">

        <label>Nom complet</label>
        <input type="text" name="nom"
               value="<?php echo e($nom); ?>" required>

        <label>Adresse email</label>
        <input type="email" name="email"
               value="<?php echo e($email); ?>" required>

        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" required>

        <label>Confirmer le mot de passe</label>
        <input type="password" name="confirmation" required>

        <button type="submit">Créer mon compte</button>

    </form>

    <p>Déjà inscrit ?
        <a href="connexion.php">Se connecter</a>
    </p>

</main>

<?php include 'includes/footer.php'; ?>