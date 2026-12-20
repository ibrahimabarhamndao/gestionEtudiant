<?php

$errors = [];
if (isset($_POST["ajout"])) {

    if (empty(trim($_POST["nom"]))) {
        $errors["nom"] = "Le nom de la classe est obligatoire.";
    } else {
        foreach ($_SESSION["classes"] as $classe) {
            if ($classe["nom"] == trim($_POST["nom"])) {
                $errors["nom"] = "Cette classe existe déjà.";
            }
        }
    }

    if (empty(trim($_POST["filiere"]))) {
        $errors["filiere"] = "La filière est obligatoire.";
    } else {
        $trouve = false;
        foreach ($_SESSION["filieres"] as $filiere) {
            if ($filiere["nom"] == trim($_POST["filiere"])) {
                $trouve = true;
            }
        }
        if (!$trouve) {
            $errors["filiere"] = "La filière choisie n'existe pas.";
        }
    }
    
    if (empty(trim($_POST["niveau"]))) {
        $errors["niveau"] = "Le niveau est obligatoire.";
    } else {
        $trouve = false;
        foreach ($_SESSION["niveaux"] as $niveau) {
            if ($niveau["nom"] == trim($_POST["niveau"])) {
                $trouve = true;
            }
        }
        if (!$trouve) {
            $errors["niveau"] = "Le niveau choisi n'existe pas.";
        }
    }

    if (empty($errors)) {
        $_SESSION["classes"][] = [
            "nom" => trim($_POST["nom"]),
            "filiere" => trim($_POST["filiere"]),
            "niveau" => trim($_POST["niveau"])
        ];
        header("Location: listeClasses.php");
        exit;
    }
}