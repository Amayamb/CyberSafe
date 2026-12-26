<?php
require_once 'database.php';
require_once 'functions.php';
// Démarrer la session
demarrerSession();
// Réserver cette page aux administrateurs
exigerAdmin();
// Récupérer et vérifier l'identifiant
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    http_response_code(400);
    exit("Identifiant d'incident invalide.");
}
// Vérifier que l'incident existe
$stmt = $pdo->prepare(
    "SELECT id, titre FROM incidents WHERE id = :id"
);
$stmt->execute(['id' => $id]);
$incident = $stmt->fetch();

if (!$incident) {
    http_response_code(404);
    exit("Incident introuvable.");
}
// Traitement de la suppression
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérifier le jeton CSRF
    verifierTokenCSRF();
    // Vérifier l'identifiant envoyé par le formulaire
    $idPost = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($idPost !== $id) {
        http_response_code(400);
        exit("Identifiant invalide.");
    }
    // Supprimer l'incident
    $stmt = $pdo->prepare(
        "DELETE FROM incidents WHERE id = :id"
    );
    $stmt->execute(['id' => $id]);
    // Message temporaire
    definirFlash('succes', 'Incident supprimé avec succès !');
    // Redirection
    header('Location: liste.php');
    exit;
}
include 'includes/header.php';
?>
<main class="auth-container">
    <h2>Supprimer un incident</h2>
    <p>
        Voulez-vous vraiment supprimer cet incident ?
    </p>
    <div class="incident">
        <h3><?php echo e($incident['titre']); ?></h3>
    </div>
    <form method="POST"
          action="supprimer.php?id=<?php echo (int) $id; ?>">
        <input
            type="hidden"
            name="id"
            value="<?php echo (int) $id; ?>"
        >
        <input
            type="hidden"
            name="csrf_token"
            value="<?php echo e(genererTokenCSRF()); ?>">
        <button type="submit">
            Confirmer la suppression
        </button>
        <a href="liste.php">Annuler</a>
    </form>
</main>
<?php include 'includes/footer.php'; ?>
