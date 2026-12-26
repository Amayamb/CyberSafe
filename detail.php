<?php
require_once 'database.php';
require_once 'functions.php';
demarrerSession();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$incident = null;

if ($id !== false && $id !== null && $id > 0) {

    $sql = "SELECT incidents.*, entreprises.nom AS entreprise
            FROM incidents
            INNER JOIN entreprises
            ON incidents.entreprise_id = entreprises.id
            WHERE incidents.id = :id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['id' => $id]);

    $incident = $stmt->fetch();
}

if (!$incident) {
    http_response_code(404);
}

include 'includes/header.php';
?>

<main>

    <?php if (!$incident) { ?>

        <h2>Erreur 404</h2>
        <p>Incident introuvable.</p>

    <?php } else { ?>

        <h2><?php echo e($incident['titre']); ?></h2>

        <p>
            Description :
            <?php echo e($incident['description']); ?>
        </p>

        <p>
            Gravité :
            <?php echo e($incident['gravite']); ?>
        </p>

        <p>
            Statut :
            <?php echo e($incident['statut']); ?>
        </p>

        <p>
            Entreprise :
            <?php echo e($incident['entreprise']); ?>
        </p>

        <p>
            Date :
            <?php echo e($incident['date_incident']); ?>
        </p>

    <?php } ?>

    <a href="liste.php">Retour aux incidents</a>

</main>

<?php include 'includes/footer.php'; ?>