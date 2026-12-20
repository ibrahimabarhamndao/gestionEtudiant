<?php


$errors = [];
if (isset($_POST["ajout"])) {
    if (empty(trim($_POST["nom"]))) {
        $errors["nom"] = "Le nom de la filière est obligatoire.";
    } else {
        foreach ($_SESSION["filieres"] as $filiere) {
            if ($filiere["nom"] == trim($_POST["nom"])) {
                $errors["nom"] = "Cette filière existe déjà.";
            }
        }
    }
    if (empty(trim($_POST["code"]))) {
        $errors["code"] = "Le code est obligatoire.";
    } else {
        foreach ($_SESSION["filieres"] as $filiere) {
            if ($filiere["code"] == trim($_POST["code"])) {
                $errors["code"] = "Ce code est déjà utilisé.";
            }
        }
    }

    if (empty($errors)) {
        $_SESSION["filieres"][] = [
            "nom" => trim($_POST["nom"]),
            "code" => trim($_POST["code"])
        ];
        header("Location: listefiliere.php");
        exit;
    }
}
