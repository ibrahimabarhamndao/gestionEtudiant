<?php
session_start();
// session_unset();
// session_destroy();


$etudiants = [

     ["nom"=>"Ndiaye","prenom"=>"Modou","email"=>"modoundiaye@gmail.com"],
     ["nom"=>"Ndoye","prenom"=>"Moussa","email"=>"moussaNdoye@gmail.com"],    
     ["nom"=>"Diallo","prenom"=>"Oumar","email"=>"oumarDiallo@gmail.com"],
     ["nom"=>"Fall","prenom"=>"Khady","email"=>"khadyfall@gmail.com"],
     ["nom"=>"Faye","prenom"=>"Fatou","email"=>"fatoufaye@gmail.com"],
     ["nom"=>"Ndoye","prenom"=>"Gabriel","email"=>"gabrielndoye@gmail.com"],
     ["nom"=>"Camara","prenom"=>"Toumany","email"=>"toumanycamara@gmail.com"],

];

$filieres = [

];

if (!isset($_SESSION["etudiants"])) {
    $_SESSION["etudiants"]=$etudiants;
}
