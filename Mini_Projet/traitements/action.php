<?php
require_once "taches.php";

/*AJOUT D'UNE TÂCHE */
if (isset($_POST["action"]) && $_POST["action"] === "ajouter") {

    $taches = lireTaches();

    $taches[] = [
        "id" => genererId($taches),
        "titre" => htmlspecialchars($_POST["titre"]),
        "description" => htmlspecialchars($_POST["description"]),
        "priorite" => $_POST["priorite"],
        "statut" => "à faire",
        "date_creation" => date("Y-m-d"),
        "date_limite" => $_POST["date_limite"],
        "responsable" => "Soukeyna"
    ];

    enregistrerTaches($taches);
    header("Location: ../index.php?page=indexTaches");
    exit;
}
/* CHANGER LE STATUT */
if (isset($_GET["action"]) && $_GET["action"] === "statut" && isset($_GET["id"])) {

    $id = (int) $_GET["id"];
    $taches = lireTaches();

    foreach ($taches as &$tache) {
        if ($tache["id"] === $id) {

            if ($tache["statut"] === "à faire") {
                $tache["statut"] = "en cours";
            } elseif ($tache["statut"] === "en cours") {
                $tache["statut"] = "terminée";
            }

            break;
        }
    }

    enregistrerTaches($taches);
    header("Location: ../index.php?page=indexTaches");
    exit;
}

/*SUPPRIMER UNE TÂCHE */
if (isset($_GET["action"]) && $_GET["action"] === "supprimer" && isset($_GET["id"])) {

    $id = (int) $_GET["id"];
    $taches = lireTaches();

    $taches = array_filter($taches, fn($tache) => $tache["id"] !== $id);

    enregistrerTaches(array_values($taches));
    header("Location: ../index.php?page=indexTaches");
    exit;
}

/*MODIFIER UNE TÂCHE*/
if (isset($_POST["action"]) && $_POST["action"] === "modifier") {

    $id = (int) $_POST["id"];
    $taches = lireTaches();
    

    foreach ($taches as &$tache) {
        if ($tache["id"] === $id && $tache["statut"] !== "terminée") {

            $tache["titre"] = $_POST["titre"];
            $tache["description"] = $_POST["description"];
            $tache["priorite"] = $_POST["priorite"];
            $tache["date_limite"] = $_POST["date_limite"];

            break;
        }
    }

    enregistrerTaches($taches);
    header("Location: ../index.php?page=indexTaches");
    exit;
}
