<?php
require_once 'datas.php';

$errors = [];
if (isset($_POST["ajout"])) {

    if (empty(trim($_POST["prenom"]))) {
        $errors["prenom"] = "Le prénom est obligatoire.";
    }

    if (empty(trim($_POST["nom"]))) {
        $errors["nom"] = "Le nom est obligatoire.";
    }
    
    if (empty(trim($_POST["email"]))) {
        $errors["email"] = "L'email est obligatoire.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "L'adresse email n'est pas valide.";
    }

    if (empty($errors)) {
        $_SESSION["etudiants"][] = [
            "nom" => trim($_POST["nom"]),
            "prenom" => trim($_POST["prenom"]),
            "email" => trim($_POST["email"])
        ];
        header("Location: listeEtu.php");
        exit;
    }
}
?>