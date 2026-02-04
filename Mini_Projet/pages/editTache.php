<?php
require_once "traitements/taches.php";

$id = $_GET['id'] ?? null;
$taches = lireTaches();

// récupérer la tâche
$tache = null;
foreach ($taches as $t) {
    if ($t['id'] == $id) {
        $tache = $t;
        break;
    }
}

if (!$tache) {
    echo "<div class='alert alert-danger'>Tâche introuvable</div>";
    return;
}
?>

<div class="container mt-4">
    <h2>Modifier la tâche</h2>

    <form method="POST" action="traitements/action.php">
        <input type="hidden" name="action" value="modifier">
        <input type="hidden" name="id" value="<?= $tache['id'] ?>">

        <div class="mb-3">
            <label class="form-label">Titre</label>
            <input type="text" name="titre"
                   class="form-control"
                   value="<?= htmlspecialchars($tache['titre']) ?>" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description"
                      class="form-control"
                      rows="3"><?= htmlspecialchars($tache['description']) ?></textarea>
        </div>

        <div class="row mb-3">
            <div class="col">
                <label class="form-label">Priorité</label>
                <select name="priorite" class="form-select">
                    <option <?= $tache['priorite']=="basse"?"selected":"" ?>>basse</option>
                    <option <?= $tache['priorite']=="moyenne"?"selected":"" ?>>moyenne</option>
                    <option <?= $tache['priorite']=="haute"?"selected":"" ?>>haute</option>
                </select>
            </div>

            <div class="col">
                <label class="form-label">Statut</label>
                <select name="statut" class="form-select">
                    <option <?= $tache['statut']=="à faire"?"selected":"" ?>>A faire</option>
                    <option <?= $tache['statut']=="en cours"?"selected":"" ?>>En cours</option>
                    <option <?= $tache['statut']=="terminée"?"selected":"" ?>>Terminée</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Date limite</label>
            <input type="date"
                   name="date_limite"
                   class="form-control"
                   value="<?= $tache['date_limite'] ?>">
        </div>

        <button class="btn btn-success">Enregistrer</button>
        <a href="?page=indexTaches" class="btn btn-secondary">Annuler</a>
    </form>
</div>
