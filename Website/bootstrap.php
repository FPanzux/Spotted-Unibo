<?php
session_start(); // avvio la sessione PHP per la gestione dell'autenticazione e dei dati dell'utente
require_once("db/database.php"); // includo la classe per la gestione del db
require_once("utils/functions.php"); // includo le funzioni di utilità utilizzate dal sito
$dbh = new DatabaseHelper("localhost", "root", "", "spotted", 3306); // creo l'istanza della classe che gestisce la connesione al db
?>