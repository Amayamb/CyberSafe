<?php
require_once 'database.php';
require_once 'functions.php';
demarrerSession();
exigerAdmin();
$erreurs = [];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$modeModification = $id !== null && $id !== false && $id > 0;

// Récupérer les entreprises
$stmt = $pdo->query("SELECT id, nom FROM entreprises ORDER BY nom");
$entreprises = $stmt->fetchAll();

// Valeurs initiales
$incident = [
    'titre' => '',
    'description' => '',
    'gravite' => '',
    'date' => '',
    'entreprise_id' => ''
];

// Si modification, récupérer l'incident existant
if ($modeModification) {

    $stmt = $pdo->prepare("SELECT * FROM incidents WHERE id = :id");
    $stmt->execute(['id' => $id]);

    $incidentExistant = $stmt->fetch();

    if (!$incidentExistant) {
        http_response_code(404);
        exit("Incident introuvable.");
    }

    $incident = [
        'titre' => $incidentExistant['titre'],
        'description' => $incidentExistant['description'],
        'gravite' => $incidentExistant['gravite'],
        'date' => $incidentExistant['date_incident'],
        'entreprise_id' => (string) $incidentExistant['entreprise_id']
    ];
}

// Traitement du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     verifierTokenCSRF();
    $incident['titre'] = trim($_POST['titre'] ?? '');
    $incident['description'] = trim($_POST['description'] ?? '');
    $incident['gravite'] = $_POST['gravite'] ?? '';
    $incident['date'] = $_POST['date'] ?? '';
    $incident['entreprise_id'] = $_POST['entreprise_id'] ?? '';

    // Validation commune
    $erreurs = validerIncident($incident);

    // Vérifier l'entreprise choisie dans la base
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM entreprises WHERE id = :id");
    $stmt->execute(['id' => $incident['entreprise_id']]);

    if (!$stmt->fetchColumn()) {
        $erreurs[] = "Veuillez choisir une entreprise valide.";
    }

    if (empty($erreurs)) {

        if ($modeModification) {

            $sql = "UPDATE incidents SET
                    entreprise_id = :entreprise_id,
                    titre = :titre,
                    description = :description,
                    gravite = :gravite,
                    date_incident = :date
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'entreprise_id' => $incident['entreprise_id'],
                'titre' => $incident['titre'],
                'description' => $incident['description'],
                'gravite' => $incident['gravite'],
                'date' => $incident['date'],
                'id' => $id
            ]);

           definirFlash('succes', 'Incident modifié avec succès !');
            header('Location: liste.php');
            exit;

        } else {

            $sql = "INSERT INTO incidents
                    (entreprise_id, titre, description, gravite, statut, date_incident)
                    VALUES
                    (:entreprise_id, :titre, :description, :gravite, :statut, :date)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                'entreprise_id' => $incident['entreprise_id'],
                'titre' => $incident['titre'],
                'description' => $incident['description'],
                'gravite' => $incident['gravite'],
                'statut' => 'En cours',
                'date' => $incident['date']
            ]);

           definirFlash('succes', 'Incident ajouté avec succès !');
             header('Location: liste.php');
            exit;
        }
    }
}

include 'includes/header.php';
?>

<main>

    <h2>
        <?php echo $modeModification ? 'Modifier un incident' : 'Déclarer un incident'; ?>
    </h2>

    <?php foreach ($erreurs as $erreur) { ?>
        <p class="erreurs"><?php echo e($erreur); ?></p>
    <?php } ?>

    <form method="POST"
          action="ajouter.php<?php echo $modeModification ? '?id=' . (int) $id : ''; ?>">
          <input
    type="hidden"
    name="csrf_token"
    value="<?php echo e(genererTokenCSRF()); ?>">

        <label for="titre">Titre :</label>
        <input type="text" id="titre" name="titre"
               value="<?php echo e($incident['titre']); ?>" required>

        <label for="description">Description :</label>
        <textarea id="description" name="description" required><?php echo e($incident['description']); ?></textarea>

        <label for="gravite">Gravité :</label>
        <select id="gravite" name="gravite" required>
            <option value="">Choisir</option>
            <?php foreach (['Faible', 'Moyenne', 'Élevée', 'Critique'] as $gravite) { ?>
                <option value="<?php echo e($gravite); ?>"
                    <?php echo $incident['gravite'] === $gravite ? 'selected' : ''; ?>>
                    <?php echo e($gravite); ?>
                </option>
            <?php } ?>
        </select>

        <label for="date">Date :</label>
        <input type="date" id="date" name="date"
               value="<?php echo e($incident['date']); ?>" required>

        <label for="entreprise_id">Entreprise :</label>
        <select id="entreprise_id" name="entreprise_id" required>
            <option value="">Choisir une entreprise</option>

            <?php foreach ($entreprises as $entreprise) { ?>
                <option value="<?php echo (int) $entreprise['id']; ?>"
                    <?php echo (string) $entreprise['id'] === $incident['entreprise_id'] ? 'selected' : ''; ?>>
                    <?php echo e($entreprise['nom']); ?>
                </option>
            <?php } ?>
        </select>

        <button type="submit">
            <?php echo $modeModification ? 'Enregistrer les modifications' : 'Ajouter l’incident'; ?>
        </button>

    </form>

</main>

<?php include 'includes/footer.php'; ?>