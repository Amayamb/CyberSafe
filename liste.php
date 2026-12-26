<?php
require_once 'database.php';
require_once 'functions.php';
demarrerSession();
// 1. Récupérer la recherche
$recherche = trim($_GET['q'] ?? '');
// 2. Configurer la pagination
$limite = 5;
$page = filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT);
if (!$page || $page < 1) {
    $page = 1;
}
// 3. Préparer les conditions de recherche
$conditions = "";
$parametres = [];

if ($recherche !== '') {
    $conditions = " WHERE incidents.titre LIKE :recherche";
    $parametres['recherche'] = '%' . $recherche . '%';
}
// 4. Compter le nombre total d'incidents
$sqlCount = "SELECT COUNT(*) FROM incidents" . $conditions;
$stmtCount = $pdo->prepare($sqlCount);
$stmtCount->execute($parametres);
$totalIncidents = (int) $stmtCount->fetchColumn();
// 5. Calculer le nombre de pages
$totalPages = max(1, (int) ceil($totalIncidents / $limite));
if ($page > $totalPages) {
    $page = $totalPages;
}
// Calculer le point de départ
$debut = ($page - 1) * $limite;

// 6. Récupérer les incidents depuis MySQL
$sql = "SELECT incidents.*, entreprises.nom AS entreprise
        FROM incidents
        INNER JOIN entreprises
        ON incidents.entreprise_id = entreprises.id"
        . $conditions .
        " ORDER BY incidents.date_incident DESC
          LIMIT :limite OFFSET :debut";

$stmt = $pdo->prepare($sql);

// Ajouter les paramètres de recherche
foreach ($parametres as $nom => $valeur) {
    $stmt->bindValue($nom, $valeur, PDO::PARAM_STR);
}

// Ajouter les paramètres de pagination
$stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
$stmt->bindValue(':debut', $debut, PDO::PARAM_INT);
$stmt->execute();
$incidents = $stmt->fetchAll();
include 'includes/header.php';
?>
<main>
    <h2>Gestion des incidents CyberSafe</h2>
    <a href="ajouter.php">+ Ajouter un incident</a>
    <form method="GET" action="liste.php">
        <input
            type="text"
            name="q"
            placeholder="Rechercher un incident..."
            value="<?php echo e($recherche); ?>"
        >
        <button type="submit">Rechercher</button>
    </form>
    <?php if (count($incidents) > 0) { ?>
        <?php foreach ($incidents as $incident) { ?>
            <div class="incident">
                <h3>
                    <?php echo e($incident['titre']); ?>
                </h3>
                <p>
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
                <!-- Actions -->
                <a href="detail.php?id=<?php echo (int) $incident['id']; ?>">
                    Détails
                </a>
                <a href="ajouter.php?id=<?php echo (int) $incident['id']; ?>">
                    Modifier
                </a>
                <a href="supprimer.php?id=<?php echo (int) $incident['id']; ?>">
                    Supprimer
                </a>
            </div>
        <?php } ?>
    <?php } else { ?>
        <p>Aucun incident trouvé.</p>
    <?php } ?>
    <div class="pagination">
        <?php if ($page > 1) { ?>
            <a href="?page=<?php echo $page - 1; ?>&q=<?php echo urlencode($recherche); ?>">
                Précédent
            </a>
        <?php } ?>
        <span>
            Page <?php echo $page; ?> / <?php echo $totalPages; ?>
        </span>
        <?php if ($page < $totalPages) { ?>
            <a href="?page=<?php echo $page + 1; ?>&q=<?php echo urlencode($recherche); ?>">
                Suivant
            </a>
        <?php } ?>
    </div>
</main>
<?php include 'includes/footer.php'; ?>