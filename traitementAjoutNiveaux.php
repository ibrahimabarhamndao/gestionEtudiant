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
   

    if (empty($errors)) {
        $_SESSION["niveaux"][] = [
            "nom" => trim($_POST["nom"]),
        ];
        header("Location: listeNiveaux.php");
        exit;
    }
}
