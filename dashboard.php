<?php
require_once 'database.php';
require_once 'functions.php';
// Démarrer la session et vérifier les droits
demarrerSession();
exigerAdmin();

// Nombre total d'incidents
$stmt = $pdo->query("SELECT COUNT(*) FROM incidents");
$totalIncidents = (int) $stmt->fetchColumn();

// Nombre d'incidents critiques
$stmt = $pdo->query(
    "SELECT COUNT(*) FROM incidents WHERE gravite = 'Critique'"
);
$incidentsCritiques = (int) $stmt->fetchColumn();

// Nombre d'incidents en cours
$stmt = $pdo->query(
    "SELECT COUNT(*) FROM incidents WHERE statut = 'En cours'"
);
$incidentsEnCours = (int) $stmt->fetchColumn();

// Nombre d'incidents résolus
$stmt = $pdo->query(
    "SELECT COUNT(*) FROM incidents WHERE statut = 'Résolu'"
);
$incidentsResolus = (int) $stmt->fetchColumn();

// Répartition des incidents par gravité
$stmt = $pdo->query(
    "SELECT gravite, COUNT(*) AS total
     FROM incidents
     GROUP BY gravite"
);
$repartition = $stmt->fetchAll();

// Afficher le header
include 'includes/header.php';
?>
<main class="dashboard-container">
    <h2>Tableau de bord CyberSafe</h2>
    <p>Vue générale des incidents de cybersécurité.</p>
    <div class="dashboard-grid">
        <div class="stat-card">
            <h3>Total des incidents</h3>
            <p><?php echo $totalIncidents; ?></p>
        </div>
        <div class="stat-card">
            <h3>Incidents critiques</h3>
            <p><?php echo $incidentsCritiques; ?></p>
        </div>
        <div class="stat-card">
            <h3>Incidents en cours</h3>
            <p><?php echo $incidentsEnCours; ?></p>
        </div>
        <div class="stat-card">
            <h3>Incidents résolus</h3>
            <p><?php echo $incidentsResolus; ?></p>
        </div>
    </div>
    <h3>Répartition par gravité</h3>
    <div class="repartition">
        <?php foreach ($repartition as $ligne) { ?>
            <div class="repartition-item">
                <span>
                    <?php echo e($ligne['gravite']); ?>
                </span>
                <strong>
                    <?php echo (int) $ligne['total']; ?>
                </strong>
            </div>
        <?php } ?>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<div class="graphique-container">
    <h3>Répartition des incidents par gravité</h3>
    <canvas id="graphiqueIncidents"></canvas>
</div>
<script>
const donnees = <?php echo json_encode($repartition); ?>;
const totalIncidents = donnees.reduce(
    (total, item) => total + Number(item.total),
    0
);
const couleurs = {
    'Faible': '#FFD60A',
    'Moyenne': '#FF9F1C',
    'Élevée': '#FF6B00',
    'Critique': '#EF4444'
};
new Chart(document.getElementById('graphiqueIncidents'), {
    type: 'doughnut',
    data: {
        labels: donnees.map(item => item.gravite),
        datasets: [{
            data: donnees.map(item => Number(item.total)),
            backgroundColor: donnees.map(
                item => couleurs[item.gravite] || '#A1A1AA'
            ),
            borderColor: '#171719',
            borderWidth: 4,
            hoverOffset: 10
        }]
    },
    plugins: [{
    id: 'texteCentre',

    afterDraw(chart) {
        const { ctx, chartArea } = chart;

        const centreX = (chartArea.left + chartArea.right) / 2;
        const centreY = (chartArea.top + chartArea.bottom) / 2;

        ctx.save();

        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';

        ctx.font = 'bold 32px Arial';
        ctx.fillStyle = '#FFD60A';

        ctx.fillText(totalIncidents, centreX, centreY);

        ctx.font = '14px Arial';
        ctx.fillStyle = '#F5F5F5';

        ctx.fillText('Incidents', centreX, centreY + 28);

        ctx.restore();
    }
}],
    options: {
        responsive: true,
        maintainAspectRatio: true,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    color: '#F5F5F5',
                    padding: 20
                }
            }
        },
        cutout: '65%'
    }
});
</script>
<?php include 'includes/footer.php'; ?>