
<?php
require_once 'functions.php';

// Démarrer la session
demarrerSession();

// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION['utilisateur'])) {
    header('Location: connexion.php');
    exit;
}

// Récupérer les informations de l'utilisateur
$utilisateur = $_SESSION['utilisateur'];

// Afficher le header
include 'includes/header.php';
?>

<main class="auth-container">

    <h2>Mon compte</h2>

    <div class="profil-info">

        <p>
            <strong>Nom :</strong>
            <?php echo e($utilisateur['nom']); ?>
        </p>

        <p>
            <strong>Email :</strong>
            <?php echo e($utilisateur['email']); ?>
        </p>

        <p>
            <strong>Rôle :</strong>
            <?php echo e($utilisateur['role']); ?>
        </p>

    </div>

    <form method="POST" action="deconnexion.php">

        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo e(genererTokenCSRF()); ?>"
        >

        <button type="submit">Se déconnecter</button>

    </form>

    <p>
        <a href="index.php">Retour à l'accueil</a>
    </p>

</main>

<?php include 'includes/footer.php'; ?>
