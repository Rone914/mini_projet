<?php
// Chemin des ressources publiques
$dossier_public = "http://localhost/l2gl/MINIPROJETPHP/public/";

// Page demandée
$page = $_GET['page'] ?? 'indexTaches';

// Pages autorisées
$pagesAutorisees = [
    'indexTaches',
    'editTache',
    'dashboard',
    'accueil'
];

if (!in_array($page, $pagesAutorisees)) {
    $page = 'erreur404';
}

// Inclusion du template
require_once "includes/header.php";
require_once "includes/navbar.php";
require_once "includes/sidebar.php";

// Page centrale
require_once "pages/$page.php";

// Footer
require_once "includes/footer.php";