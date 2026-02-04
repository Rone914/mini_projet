<?php

require_once "traitements/taches.php";

$taches = lireTaches();

foreach ($taches as &$t) {

    
    $t['class_priorite'] =
        $t['priorite'] === 'Haute' ? 'bg-danger' :
        ($t['priorite'] === 'Moyenne' ? 'bg-warning' : 'bg-secondary');

    
    $t['class_statut'] =
        $t['statut'] === 'Terminée' ? 'bg-success' :
        ($t['statut'] === 'En cours' ? 'bg-info' : 'bg-secondary');

    
    $t['modifiable'] = $t['statut'] !== 'terminée';

    
    $t['en_retard'] = estEnRetard($t);
    $t['class_retard'] = $t['en_retard'] ? 'table-danger' : '';
}
unset($t);
?>



<div class="container-fluid px-4">
    <h1 class="mt-4 mb-4">Gestion des tâches</h1>

    
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Ajouter une tâche
        </div>

        <div class="card-body">
            <form method="POST" action="traitements/action.php">

                <input type="hidden" name="action" value="ajouter">

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Titre</label>
                        <input type="text" name="titre" class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Priorité</label>
                        <select name="priorite" class="form-select">
                            <option value="basse">Basse</option>
                            <option value="moyenne">Moyenne</option>
                            <option value="haute">Haute</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description</label>
                    <textarea name="description" class="form-control" rows="3" required></textarea>
                </div>

                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label class="form-label">Date limite</label>
                        <input type="date" name="date_limite" class="form-control" required>
                    </div>

                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary mt-3">
                             Ajouter la tâche
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    
    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Liste des tâches
        </div>

        <div class="card-body">

            <!-- RECHERCHE & FILTRES -->
            <div class="d-flex gap-2 mb-3">
                <input type="text" id="search"
                       class="form-control"
                       style="max-width:250px"
                       placeholder="Rechercher...">

                <select id="filtreStatut" class="form-select" style="max-width:180px">
                    <option value="">Tous statuts</option>
                    <option value="à faire">À faire</option>
                    <option value="en cours">En cours</option>
                    <option value="terminée">Terminée</option>
                </select>

                <select id="filtrePriorite" class="form-select" style="max-width:180px">
                    <option value="">Toutes priorités</option>
                    <option value="basse">Basse</option>
                    <option value="moyenne">Moyenne</option>
                    <option value="haute">Haute</option>
                </select>
            </div>

            <table class="table table-bordered table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Titre</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Date limite</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($taches as $t): ?>
                    <tr class="<?= $t['class_retard'] ?>"
                        data-text="<?= strtolower($t['titre'].' '.$t['description']) ?>"
                        data-statut="<?= $t['statut'] ?>"
                        data-priorite="<?= $t['priorite'] ?>">

                        <td><?= htmlspecialchars($t['titre']) ?></td>

                        <td>
                            <span class="badge <?= $t['class_priorite'] ?>">
                                <?= ucfirst($t['priorite']) ?>
                            </span>
                        </td>

                        <td>
                            <span class="badge <?= $t['class_statut'] ?>">
                                <?= ucfirst($t['statut']) ?>
                            </span>
                            <?php if ($t['en_retard']): ?>
                                <div class="text-danger small">En retard</div>
                            <?php endif; ?>
                        </td>

                        <td><?= $t['date_limite'] ?></td>

                        <td>
                            <?php if ($t['modifiable']): ?>
                                <a href="?page=editTache&id=<?= $t['id'] ?>"
                                   class="btn btn-sm btn-warning">
                                   Modifier
                                </a>
                            <?php endif; ?>

                            <a href="traitements/action.php?action=statut&id=<?= $t['id'] ?>"
                               class="btn btn-sm btn-primary">
                               Statut
                            </a>

                            <a href="traitements/action.php?action=supprimer&id=<?= $t['id'] ?>"
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Supprimer cette tâche ?')">
                               Supprimer
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>

            </table>
        </div>
    </div>
</div>

<!--SCRIPT DE FILTRAGE SIMPLE-->
<script>
const search   = document.getElementById('search');
const statut   = document.getElementById('filtreStatut');
const priorite = document.getElementById('filtrePriorite');

function filtrer() {
    document.querySelectorAll('tbody tr').forEach(tr => {
        const ok =
            tr.dataset.text.includes(search.value.toLowerCase()) &&
            (statut.value === '' || tr.dataset.statut === statut.value) &&
            (priorite.value === '' || tr.dataset.priorite === priorite.value);

        tr.style.display = ok ? '' : 'none';
    });
}

search.onkeyup = filtrer;
statut.onchange = filtrer;
priorite.onchange = filtrer;
</script>