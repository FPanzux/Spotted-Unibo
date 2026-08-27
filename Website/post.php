<?php
require_once("bootstrap.php");

// se non viene specificato l'Id del post, torna alla home
if(!isset($_GET["idPost"])){
    header("location: home.php");
    exit();
}

$idPost = (int)$_GET["idPost"]; // recupero e normalizzo l'Id del post
$post = $dbh->getPostById($idPost); // recupero i dati del post dal db

// se il post non esiste, reindirizzo alla home
if(!$post) {
    header("location: home.php");
    exit();
}

// Controlla se il post appartiene all'utente loggato
$isProprietario = isUserLoggedIn() && $_SESSION["idAutore"] == $post["autore"];

// Controllo da dove apro il post; default è home
$from = $_GET["from"] ?? "home";

// imposto i parametri per la visualizzazione della pagina del post
$templateParams["titolo"] = "Spotted Unibo - ".$post["titoloPost"];
$templateParams["nome"] = $isProprietario ? "template/login-posts.php" : "template/singolo-post.php"; // scelgo quale template visualizzare a seconda se l'utente che lo apre è il proprietario o meno
$templateParams["tags"] = $dbh->getTags(3);
$templateParams["post"] = $post;
$templateParams["risposte"] = $dbh->getRisposteById($idPost);
$templateParams["from"] = $from; // mantengo traccia della pagina di provenienza

// carico il template comune a tutte le pagine
require("template/base.php");
?>