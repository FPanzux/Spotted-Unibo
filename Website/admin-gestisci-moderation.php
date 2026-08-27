<?php
require_once("bootstrap.php");

// controllo che l'utente loggato sia effettivamente l'Admin
if(!isUserLoggedIn() || !isAdmin()){
    header("location: login.php");
    exit();
}

// gestisco la richiesta di eliminazione di un post
if(isset($_POST["action"]) && $_POST["action"] == "elimina"){
    // elimino il post selezionato
    $dbh->deletePostById($_POST["idPost"]);

    // ricarico la pagina di moderazione
    header("location: admin-gestisci-moderation.php");
    exit();
}

// preparo i dati necessari alla visualizzazione del pannello di moderazione
$templateParams["titolo"] = "Spotted Unibo - Pannello Admin";
$templateParams["nome"] = "template/admin-moderation.php";
$templateParams["tags"] = $dbh->getTags(3);
$templateParams["posts"] = $dbh->getAllPosts(); // recupero tutti i post presenti nel db

// carico il template comune a tutte le pagine
require("template/base.php");
?>