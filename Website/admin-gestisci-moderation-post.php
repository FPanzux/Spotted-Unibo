<?php
require_once("bootstrap.php");

// controllo che l'utente loggato sia effettivamente l'Admin
if(!isUserLoggedIn() || !isAdmin()){
    header("location: login.php");
    exit();
}

// gestisco l'eliminazione di un post
if(isset($_POST["action"]) && $_POST["action"] == "elimina-post"){
    // elimino il post selezionato
    $dbh->deletePostById($_POST["idPost"]);

    // torno alla pagina di moderazione
    header("location: admin-gestisci-moderation.php");
    exit();
}

// gestisco l'eliminazione di una risposta
if(isset($_POST["action"]) && $_POST["action"] == "elimina-risposta"){
    // elimino la risposta selezionata
    $dbh->deleteRispostaById($_POST["idRisposta"]);

    // recupero l'Id del post a cui apparteneva la risposta eliminata
    $idPost = $_POST["idPost"];

    // mostro la pagina di conferma e ritorno al post
    header("Refresh: 3; url=admin-gestisci-moderation-post.php?idPost=" . $idPost);
    $templateParams["titolo"] = "Spotted Unibo - Risposta eliminata";
    $templateParams["nome"] = "template/admin-risposta-eliminata.php";
    $templateParams["tags"] = $dbh->getTags(3);
    $templateParams["idPost"] = $idPost;

    // carico il template comune a tutte le pagine
    require("template/base.php");
    exit();
}

// verifico che sia stato specificato il post da visualizzare
if(!isset($_GET["idPost"])){
    header("location: admin-gestisci-moderation.php");
    exit();
}

// recupero l'Id del post
$idPost = (int)$_GET["idPost"];

// preparo i dati per la visualizzazione del post e delle sue risposte
$templateParams["titolo"] = "Spotted Unibo - Admin Moderation Post";
$templateParams["nome"] = "template/admin-post.php";
$templateParams["tags"] = $dbh->getTags(3);
$templateParams["post"] = $dbh->getPostById($idPost);
$templateParams["risposte"] = $dbh->getRisposteById($idPost);

// carico il template comune a tutte le pagine
require("template/base.php");
?>