<?php
$errors = [];
if (isset($_POST["ajout"])) {
    if (empty(trim($_POST["nom"]))) {
        $errors["nom"] = "Le nom du niveau est obligatoire.";
    } else {
        foreach ($_SESSION["niveaux"] as $niveau) {
            if ($niveau["nom"] == trim($_POST["nom"])) {
                $errors["nom"] = "Ce niveau existe déjà.";
            }
        }
    }
    if (empty(trim($_POST["cycle"]))) {
        $errors["cycle"] = "Le cycle est obligatoire.";
    } elseif ($_POST["cycle"] != "Licence" && $_POST["cycle"] != "Master") {
        $errors["cycle"] = "Le cycle choisi n'est pas valide.";
    }

    if (empty($errors)) {
        $_SESSION["niveaux"][] = [
            "nom" => trim($_POST["nom"]),
            "cycle" => trim($_POST["cycle"])
        ];
        header("Location: listeNiveaux.php");
        exit;
    }
}
