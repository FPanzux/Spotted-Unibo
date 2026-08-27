<?php
require_once("bootstrap.php");

// verifico che l'utente sia loggato,
// in caso non lo fosse lo reidirizzo alla pagina di login
if(!isUserLoggedIn()){
    header("location: login.php");
    exit();
}

// gestisco l'invio della risposta
if(isset($_POST["action"]) && $_POST["action"] == "rispondi"){
    // salvo la risposta associandola al post e all'utente, loggato, che l'ha scritta
    $dbh->insertRisposta($_POST["testo"], 
                        $_POST["idPost"], 
                        $_SESSION["idAutore"]
    );
    // dopo la pubblicazione della risposta reidirizzo nuovamente l'utente alla pagina del post
    header("Refresh: 3; url=post.php?idPost=".$_POST["idPost"]);
    // preparo la pagina di conferma dellávvenuta pubblicazione della risposta
    $templateParams["titolo"] = "Spotted-Unibo - Risposta pubblicata";
    $templateParams["nome"] = "risposta-success.php";
    $templateParams["tags"] = $dbh->getTags(3);
    require("template/base.php");
    exit();
}

// nel caso in cui non venisse specificato un post, reindirizzo alla pagina dell'archivio
if(!isset($_GET["idPost"])){
    header("location: archivio.php");
    exit();
}

// recupero e converto l'Id del post
$idPost = (int)$_GET["idPost"];

// preparo i dati necessari alla visualizzazione del form di risposta
$templateParams["titolo"] = "Spotted Unibo - Rispondi";
$templateParams["nome"] = "risposta-form.php";
$templateParams["tags"] = $dbh->getTags(3);
$templateParams["idPost"] = $_GET["idPost"];
// recupero le informazione del post a cui l'utente, loggato, vuole risposndere
$templateParams["post"]   = $dbh->getPostById($idPost);

// caricoro il template comune a tutte le pagine
require("template/base.php");
?>