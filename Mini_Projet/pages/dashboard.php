<?php
require_once "traitements/taches.php";

$taches = lireTaches();

$total = count($taches);
$terminees = 0;
$retard = 0;

foreach ($taches as $t) {
    if ($t['statut'] === 'terminée') {
        $terminees++;
    }
    if (estEnRetard($t)) {
        $retard++;
    }
}

$pourcentage = ($total > 0)
    ? round(($terminees / $total) * 100, 2)
    : 0;
?>

<div class="row">

    <!-- TOTAL TACHES -->
    <div class="col-xl-3 col-md-6">
        <div class="card bg-primary text-white mb-4">
            <div class="card-body">
                Total des tâches<br>
                <h2><?= $total ?></h2>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <span class="small text-white">Toutes les tâches</span>
                <div class="small text-white"><i class="fas fa-tasks"></i></div>
            </div>
        </div>
    </div>

    <!-- TACHES TERMINEES -->
    <div class="col-xl-3 col-md-6">
        <div class="card bg-success text-white mb-4">
            <div class="card-body">
                Tâches terminées<br>
                <h2><?= $terminees ?></h2>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <span class="small text-white">Statut: terminée</span>
                <div class="small text-white"><i class="fas fa-check"></i></div>
            </div>
        </div>
    </div>

    <!-- POURCENTAGE -->
    <div class="col-xl-3 col-md-6">
        <div class="card bg-warning text-white mb-4">
            <div class="card-body">
                Avancement<br>
                <h2><?= $pourcentage ?> %</h2>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <span class="small text-white">Progression globale</span>
                <div class="small text-white"><i class="fas fa-chart-line"></i></div>
            </div>
        </div>
    </div>

    <!-- TACHES EN RETARD -->
    <div class="col-xl-3 col-md-6">
        <div class="card bg-danger text-white mb-4">
            <div class="card-body">
                Tâches en retard<br>
                <h2><?= $retard ?></h2>
            </div>
            <div class="card-footer d-flex align-items-center justify-content-between">
                <span class="small text-white">À traiter</span>
                <div class="small text-white"><i class="fas fa-exclamation-triangle"></i></div>
            </div>
        </div>
    </div>

</div>
