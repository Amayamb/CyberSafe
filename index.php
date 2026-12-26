<?php
require_once 'database.php';
require_once 'functions.php';

$stmt = $pdo->query("SELECT COUNT(*) FROM incidents");
$totalIncidents = $stmt->fetchColumn();

include 'includes/header.php';
?>

<main>
    <h2>Bienvenue sur CyberSafe</h2>

    <p>
        CyberSafe est une plateforme de protection informatique
        destinée aux entreprises.
    </p>

    <h3>Notre mission</h3>

    <p>
        Identifier, suivre et gérer les incidents de sécurité
        informatique afin de protéger les systèmes des entreprises.
    </p>

    <h3>Tableau de bord</h3>

    <p>
        Nombre total d'incidents :
        <strong><?php echo (int) $totalIncidents; ?></strong>
    </p>

    <a href="liste.php">Consulter les incidents</a>
</main>

<?php include 'includes/footer.php'; ?>