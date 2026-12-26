<?php
require_once 'database.php';
require_once 'functions.php';

demarrerSession();

$erreurs = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    verifierTokenCSRF();

    $email = trim($_POST['email'] ?? '');
    $motDePasse = $_POST['mot_de_passe'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Adresse email invalide.";
    }

    if (empty($motDePasse)) {
        $erreurs[] = "Veuillez saisir votre mot de passe.";
    }

    if (empty($erreurs)) {

        $stmt = $pdo->prepare(
            "SELECT * FROM utilisateurs WHERE email = :email"
        );

        $stmt->execute(['email' => $email]);
        $utilisateur = $stmt->fetch();

        if ($utilisateur && password_verify(
            $motDePasse,
            $utilisateur['mot_de_passe']
        )) {

            session_regenerate_id(true);

            $_SESSION['utilisateur'] = [
                'id' => $utilisateur['id'],
                'nom' => $utilisateur['nom'],
                'email' => $utilisateur['email'],
                'role' => $utilisateur['role']
            ];

            definirFlash('succes', 'Connexion réussie !');

            header('Location: index.php');
            exit;

        } else {
            $erreurs[] = "Email ou mot de passe incorrect.";
        }
    }
}

include 'includes/header.php';
?>

<main class="auth-container">

    <h2>Connexion CyberSafe</h2>

    <?php
    $flash = recupererFlash();
    if ($flash) {
    ?>
        <p class="succes">
            <?php echo e($flash['message']); ?>
        </p>
    <?php } ?>

    <?php foreach ($erreurs as $erreur) { ?>
        <p class="erreur"><?php echo e($erreur); ?></p>
    <?php } ?>

    <form method="POST" action="connexion.php">

        <input type="hidden" name="csrf_token"
               value="<?php echo e(genererTokenCSRF()); ?>">

        <label>Adresse email</label>
        <input type="email" name="email"
               value="<?php echo e($email); ?>" required>

        <label>Mot de passe</label>
        <input type="password" name="mot_de_passe" required>

        <button type="submit">Se connecter</button>

    </form>

    <p>Pas encore de compte ?
        <a href="inscription.php">Créer un compte</a>
    </p>

</main>

<?php include 'includes/footer.php'; ?>