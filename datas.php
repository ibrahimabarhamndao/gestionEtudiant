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
    ["nom"=>"Génie Logiciel","code"=>"GL"],
    ["nom"=>"Informatique et Réseaux","code"=>"IR"],
    ["nom"=>"Intelligence Artificielle","code"=>"IA"],
];

$niveaux = [
    ["nom"=>"Licence 1","cycle"=>"Licence"],
    ["nom"=>"Licence 2","cycle"=>"Licence"],
    ["nom"=>"Licence 3","cycle"=>"Licence"],
    ["nom"=>"Master 1","cycle"=>"Master"],
    ["nom"=>"Master 2","cycle"=>"Master"],
];



$classes = [
    ["nom"=>"L1 GL A","filiere"=>"Génie Logiciel","niveau"=>"Licence 1"],
    ["nom"=>"L1 IR A","filiere"=>"Informatique et Réseaux","niveau"=>"Licence 1"],
    ["nom"=>"L2 GL A","filiere"=>"Génie Logiciel","niveau"=>"Licence 2"],
];


if (!isset($_SESSION["etudiants"])) {
    $_SESSION["etudiants"]=$etudiants;
}

if (!isset($_SESSION["filieres"])) {
    $_SESSION["filieres"]=$filieres;
}

if (!isset($_SESSION["niveaux"])) {
    $_SESSION["niveaux"]=$niveaux;
}

if (!isset($_SESSION["classes"])) {
    $_SESSION["classes"]=$classes;
}