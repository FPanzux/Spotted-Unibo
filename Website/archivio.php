<?php
require_once("bootstrap.php");

// Se è una richiesta AJAX, rispondi solo con JSON
if(isset($_GET["tag"]) && isset($_GET["ajax"])){
    // converto il tag ricevuto in intero
    $idTag = (int)$_GET["tag"];

    // se il tag ricevuto è valido filtro i post
    if ($idTag > 0) {
        $posts = $dbh->getPostsByTag($idTag);
    } else { // altrimenti restituisco tutti i post
        $posts = $dbh->getPosts();
    }

    // imposto il tipo di risposta come JSON e restituisco i dati codificati
    header("Content-Type: application/json");
    echo json_encode($posts);
    exit();
}

// Altrimenti carica la pagina normalmente
$templateParams["titolo"] = "Spotted Unibo - Archivio";
$templateParams["nome"] = "archives.php";
$templateParams["tags"] = $dbh->getTags(3);
$templateParams["ricerca"] = $dbh->getTags();

// Leggi il tag dalla URL se presente
$idTag = isset($_GET["tag"]) ? (int)$_GET["tag"] : 0;

// recupero i post filtratiper tag o tutti i post
$templateParams["posts"] = $idTag > 0
    ? $dbh->getPostsByTag($idTag)
    : $dbh->getPosts();

// carico il template comune a tutte le pagine
require("template/base.php");
?>