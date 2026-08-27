<?php
require_once("bootstrap.php");

// controllo che l'utente loggato sia effettivamente l'Admin
if(!isUserLoggedIn() || !isAdmin()){
    header("location: login.php");
    exit();
}

// imposto i parametri per la pagina del pannello di controllo dell'Admin
$templateParams["titolo"] = "Spotted Unibo - Pannello Admin";
$templateParams["nome"] = "template/admin-home.php";
$templateParams["tags"] = $dbh->getTags(3);

// carico il template comune a tutte le pagine
require("template/base.php");
?>