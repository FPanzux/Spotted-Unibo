<?php
require_once("bootstrap.php");

// se l'utente è già loggato viene reindirizzato alla home
if(isUserLoggedIn()){
    header("location: home.php");
    exit();
}

// gestisco l'invio del form di registrazione
if(isset($_POST["action"]) && $_POST["action"] == "registrati"){
    // recupero i dati inseriti dall'utente
    $username = trim($_POST["username"]);
    $password = $_POST["password"];
    $nome     = trim($_POST["nome"]);

    // verifico che tutti i campi siano stati compilati
    if(empty($username) || empty($password) || empty($nome)){
        $templateParams["errore"] = "Compila tutti i campi.";
    } else {
        // tento di registrare il nuovo utente
        $successo = $dbh->registerUser($username, $password, $nome);
        if($successo){
            // in caso di successo reindirizzo l'utente alla pagina di login
            header("location: login.php?registrato=1");
            exit();
        } else {
            // in caso di fallimento segnalo che lo username è già utilizzato
            $templateParams["errore"] = "Username già in uso, scegline un altro.";
        }
    }
}

// preparo i dati necessari per visualizzare la pagina di registrazione
$templateParams["titolo"] = "Spotted Unibo - Registrazione";
$templateParams["nome"] = "template/registrazione-form.php";
$templateParams["tags"] = $dbh->getTags(3);

// carico il template comune a tutte le pagine
require("template/base.php");
?>