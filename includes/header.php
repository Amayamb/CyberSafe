<?php
require_once __DIR__ . '/../functions.php';
// Démarrer la session avant tout affichage HTML
demarrerSession();
$flash = recupererFlash();
// Vérifier si un utilisateur est connecté
$connecte = isset($_SESSION['utilisateur']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CyberSafe - Protection informatique</title>

<link rel="stylesheet" href="/devWeb/ProjetCyberSafe/index.css?v=2">
</head>

<body>
<header class="site-header">
    <div class="header-container">

        <div class="logo">
            <h1>Cyber<span>Safe</span></h1>
            <p>La cybersécurité au service des entreprises</p>
        </div>

        <nav class="navigation">
            <a href="index.php">Accueil</a>
            <a href="liste.php">Incidents</a>
            <a href="apropos.php">À propos</a>
            <?php if ($connecte) { ?>

                <a href="ajouter.php">Déclarer un incident</a>
                <a href="mon_compte.php">Mon compte</a>

                <?php if ($_SESSION['utilisateur']['role'] === 'admin') { ?>
                    <a href="liste.php">Administration</a>
                <?php } ?>
                <form method="POST" action="deconnexion.php"
                      class="form-deconnexion">
                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?php echo e(genererTokenCSRF()); ?>"
                    >
                    <button type="submit">Déconnexion</button>
                </form>
            <?php } else { ?>
                <a href="connexion.php">Connexion</a>
                <a href="inscription.php">Inscription</a>
            <?php } ?>
        </nav>
    </div>
</header>
<?php if ($flash): ?>
    <div class="flash-message <?php echo e($flash['type']); ?>">
        <?php echo e($flash['message']); ?>
    </div>
<?php endif; ?>
