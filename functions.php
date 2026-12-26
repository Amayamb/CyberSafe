<?php

// Tableau associatif des incidents CyberSafe

$incidents = [

    [
        "id" => 1,
        "titre" => "Tentative de phishing",
        "description" => "Un employé reçoit un faux email pour voler ses informations.",
        "gravite" => "Elevee",
        "statut" => "En cours"
    ],

    [
        "id" => 2,
        "titre" => "Attaque ransomware",
        "description" => "Des fichiers de l'entreprise sont bloques par un logiciel malveillant.",
        "gravite" => "Critique",
        "statut" => "Non resolu"
    ],

    [
        "id" => 3,
        "titre" => "Intrusion reseau",
        "description" => "Une personne non autorisee tente d'acceder au reseau.",
        "gravite" => "Elevee",
        "statut" => "En cours"
    ],

    [
        "id" => 4,
        "titre" => "Vol de donnees",
        "description" => "Des donnees confidentielles ont ete exposees.",
        "gravite" => "Critique",
        "statut" => "Non resolu"
    ],

    [
        "id" => 5,
        "titre" => "Attaque DDoS",
        "description" => "Un serveur subit un grand nombre de requetes malveillantes.",
        "gravite" => "Moyenne",
        "statut" => "Resolu"
    ],

    [
        "id" => 6,
        "titre" => "Logiciel malveillant",
        "description" => "Un programme suspect est detecte sur un ordinateur.",
        "gravite" => "Moyenne",
        "statut" => "En cours"
    ]

];


/**
 * Calcule le nombre de jours entre aujourd'hui et une date donnée.
 *
 * @param string $date Date au format Y-m-d.
 * @return int Nombre de jours restants.
 */
function joursAvant(string $date): int
{
    $difference = strtotime($date) - strtotime(date('Y-m-d'));
    return (int) round($difference / 86400);
}


/**
 * Sécurise une chaîne de caractères avant son affichage HTML.
 *
 * @param string $valeur Texte à sécuriser.
 * @return string Texte échappé.
 */
function e(string $valeur): string
{
    return htmlspecialchars($valeur, ENT_QUOTES, 'UTF-8');
}


/**
 * Vérifie les informations saisies pour un incident.
 *
 * Contrôle le titre, la description, la gravité et la date.
 *
 * @param array $donnees Données de l'incident à vérifier.
 * @return array Liste des erreurs de validation.
 */
function validerIncident(array $donnees): array
{
    $erreurs = [];

    if (strlen(trim($donnees['titre'] ?? '')) < 3) {
        $erreurs[] = "Le titre doit contenir au moins 3 caractères.";
    }

    if (strlen(trim($donnees['description'] ?? '')) < 10) {
        $erreurs[] = "La description doit contenir au moins 10 caractères.";
    }

    $gravites = ['Faible', 'Moyenne', 'Élevée', 'Critique'];

    if (!in_array($donnees['gravite'] ?? '', $gravites, true)) {
        $erreurs[] = "Veuillez choisir une gravité valide.";
    }

    $date = $donnees['date'] ?? '';
    $dateValide = DateTime::createFromFormat('Y-m-d', $date);

    if (!$dateValide || $dateValide->format('Y-m-d') !== $date) {
        $erreurs[] = "Veuillez saisir une date valide.";
    }

    return $erreurs;
}


/**
 * Démarre une session PHP avec des paramètres de sécurité.
 *
 * @return void
 */
function demarrerSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.use_only_cookies', '1');
        ini_set('session.use_strict_mode', '1');

        session_set_cookie_params([
            'httponly' => true,
            'secure' => false, // localhost en HTTP
            'samesite' => 'Lax'
        ]);

        session_start();
    }
}


/**
 * Vérifie que l'utilisateur connecté possède le rôle administrateur.
 *
 * Redirige vers la connexion si l'accès est refusé.
 *
 * @return void
 */
function exigerAdmin(): void
{
    demarrerSession();

    if (
        !isset($_SESSION['utilisateur']) ||
        $_SESSION['utilisateur']['role'] !== 'admin'
    ) {
        header('Location: connexion.php');
        exit;
    }
}


/**
 * Génère un jeton CSRF sécurisé pour protéger les formulaires.
 *
 * @return string Jeton CSRF.
 */
function genererTokenCSRF(): string
{
    demarrerSession();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}


/**
 * Vérifie le jeton CSRF envoyé par un formulaire POST.
 *
 * Interrompt la requête si le jeton est invalide.
 *
 * @return void
 */
function verifierTokenCSRF(): void
{
    demarrerSession();

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        http_response_code(403);
        exit("Requête refusée.");
    }
}


/**
 * Enregistre un message temporaire dans la session.
 *
 * @param string $type Type du message.
 * @param string $message Contenu du message.
 * @return void
 */
function definirFlash(string $type, string $message): void
{
    demarrerSession();

    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}


/**
 * Récupère puis supprime le message temporaire de la session.
 *
 * @return array|null Message récupéré ou null.
 */
function recupererFlash(): ?array
{
    demarrerSession();

    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);

    return $flash;
}

?>