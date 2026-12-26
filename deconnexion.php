<?php
require_once 'functions.php';

demarrerSession();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Méthode non autorisée.");
}

verifierTokenCSRF();

$_SESSION = [];

session_regenerate_id(true);

session_destroy();

header('Location: connexion.php');
exit;