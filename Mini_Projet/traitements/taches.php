<?php

$chemin = __DIR__ . '/../data/taches.json';


function lireTaches(): array {
    global $chemin;
    if (!file_exists($chemin)) return [];
    return json_decode(file_get_contents($chemin), true) ?? [];
}

function enregistrerTaches(array $taches): void {
    global $chemin;
    file_put_contents($chemin, json_encode($taches, JSON_PRETTY_PRINT));
}

function genererId(array $taches): int {
    return empty($taches) ? 1 : max(array_column($taches, 'id')) + 1;
}

function estEnRetard(array $tache): bool {
    if ($tache['statut'] === 'terminée') return false;
    return $tache['date_limite'] < date('Y-m-d');
}