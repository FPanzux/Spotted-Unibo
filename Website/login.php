<?php
require_once("bootstrap.php");

// gestisco il tentativo di login dell'utente
if(isset($_POST["username"]) && isset($_POST["password"])) {
    // verifico le credenziali sul db
    $login_result = $dbh->checkLogin($_POST["username"], $_POST["password"]);  

    // se le credenziali sono corrette, recupero l'utente
    if(count($login_result) > 0){
        registerLoggedUser($login_result[0]);
        // reindirizzo l'utente in base al suo ruolo, Admin o utente fruitore
        if(isAdmin()){
            header("location: admin.php");
        } else {
            header("location: login.php");
        }
        exit();
    } else {
        // meaaggio di errore in caso di credenziali errate
        $templateParams["errorelogin"] = "Username o password errati";
    }
}

// se l'utente è già loggato mostra la sua pagina personalizzata
if(isUserLoggedIn()){
    // imposto i parametri per visualizzare l'area personale dell'utente loggato
    $templateParams["titolo"] = "Spotted Unibo - Area personale ";
    $templateParams["nome"] = "login-home.php";
    $templateParams["posts"] = $dbh->getUserPosts($_SESSION["idAutore"]);
} else {
    // se l'utente non è loggato mostra il form di login
    $templateParams["titolo"] = "Spotted Unibo - Login";
    $templateParams["nome"] = "login-form.php";
}

// parametri comuni per la visualizzazione
$templateParams["tags"] = $dbh->getTags(3);

// carico il template comune a tutte le pagine
require("template/base.php");
?>