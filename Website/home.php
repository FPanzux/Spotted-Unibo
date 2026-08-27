<?php
require_once("bootstrap.php");

// Prepariamo parametri template
// Parametri base
$templateParams["titolo"] = "Spotted Unibo - Home";
$templateParams["nome"] = "lista-posts.php";
$templateParams["tags"] = $dbh->getTags(3);

// Parametri specifici
$templateParams["posts"] = $dbh->getPosts(3, TRUE);

// carico il template comune a tutte le pagine
require("template/base.php");
?>
