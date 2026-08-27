<?php
require_once("bootstrap.php");

// verifico che l'utente loggato sia effettivamente l'Admin
if(!isUserLoggedIn() || !isAdmin()){
    header("location: login.php");
    exit();
}

// blocco aggiungi tag
if(isset($_POST["action"]) && $_POST["action"] == "aggiungiTag"){
    // aggiungo il nuovo tag nel db
    $risultato = $dbh->insertTag($_POST["nomeTag"]);

    if($risultato){
        // mostro la pagina di conferma e reidirizzo alla pagina di gestione dei tag
        header("Refresh: 3; url=admin-gestisci-tags.php");
        $templateParams["titolo"] = "Spotted-Unibo - Tag Aggiunto";
        $templateParams["nome"] = "template/admin-tag-success.php";
        $templateParams["tags"] = $dbh->getTags(3);
        // carico il template comune a tutte le pagine
        require("template/base.php");
    } else {
        header("location: admin-gestisci-tags.php?errore=duplicato");
    }

    exit();
}

// blocco modifica tag (GET)
if(isset($_GET["action"]) && $_GET["action"] == "modificaTag"){
    // recupero il tag da modificare
    $tag = $dbh->getTagById($_GET["idTag"]);

    // mostro il form di modifica
    $templateParams["titolo"] = "Spotted-Unibo - Modifica tag";
    $templateParams["nome"] = "template/admin-modifica-tag.php";
    $templateParams["tags"] = $dbh->getTags(3);
    $templateParams["tag"] = $tag;

    // carico il template comune a tutte le pagine
    require("template/base.php");
    exit();
}

// blocco modifica tag (POST)
if(isset($_POST["action"]) && $_POST["action"] == "modificaTag"){
    // aggiorno il nome del tag selezionato
    $dbh->updateTag(intval($_POST["idTag"]), $_POST["nomeTag"]);

    // ritorno alla pagina di gestione dei tag
    header("Refresh: 3; url=admin-gestisci-tags.php");
    $templateParams["titolo"] = "Spotted-Unibo - Tag modificato";
    $templateParams["nome"] = "template/admin-tag-edit.php";
    $templateParams["tags"] = $dbh->getTags(3);
    require("template/base.php");
    exit();
}

// blocco elimina tag
if(isset($_POST["action"]) && $_POST["action"] == "eliminaTag"){
    // elimino il tag selezionato
    $dbh->deleteTag(intval($_POST["idTag"]));

    // mostro la pagina di conferma e reindirizzo alla pagina di gestione dei tag
    header("Refresh: 3; url=admin-gestisci-tags.php");
    $templateParams["titolo"] = "Spotted-Unibo - Tag Eliminato";
    $templateParams["nome"] = "template/admin-tag-deletion.php";
    $templateParams["tags"] = $dbh->getTags(3);
    require("template/base.php");
    exit();
}

// preparo i parametri per la visualizzazione della pagina di gestione dei tag
$templateParams["titolo"] = "Spotted-Unibo - Gestisci tags";
$templateParams["nome"] = "template/admin-tags.php";
$templateParams["tags"] = $dbh->getTags(3);
$templateParams["allTags"] = $dbh->getTagsAdmin(); // recupero l'elenco completo dei tag

// carico il template comune a tutte le pagine
require("template/base.php");
?>