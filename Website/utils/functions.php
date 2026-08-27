<?php

// Verifica che l'utente sia loggato
function isUserLoggedIn(){
    return !empty($_SESSION["idAutore"]);
}

// Registra i dati dell'utente che ha effettuato il login
function registerLoggedUser($user){
    $_SESSION["idAutore"] = $user["idAutore"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["nome"] = $user["nome"];
    $_SESSION["isAdmin"] = $user["isAdmin"];
}

// Funzione per controllare se l'user attualmente loggato è l'admin
function isAdmin(){
    return !empty($_SESSION["isAdmin"]) && $_SESSION["isAdmin"] == 1;
}

?>