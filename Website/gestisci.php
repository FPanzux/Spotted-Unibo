<?php
require_once("bootstrap.php");

// se l'utente non è loggato lo reindirizzo alla pagina di login
if(!isUserLoggedIn()){
    header("location: login.php");
    exit();
}

// blocco soddisfatto
if(isset($_POST["action"]) && $_POST["action"] == "soddisfatto"){
    // recupero il post da aggiornare
    $post = $dbh->getPostById($_POST["idPost"]);

    // controllo che il post esista e che appartenga all'utente loggato
    if(!$post || $post["autore"] != $_SESSION["idAutore"]){
        header("location: login.php");
        exit();
    }

    // marco il post come soddisfatto
    $dbh->setPostSoddisfatto($_POST["idPost"]);

    // messaggio di conferma e reindirizzamento
    header("Refresh: 3; url=login.php");
    $templateParams["titolo"] = "Spotted-Unibo - Post Soddisfatto";
    $templateParams["nome"] = "login-soddisfatto.php";
    $templateParams["tags"] = $dbh->getTags(3);

    // carico il template comune a tutte le pagine
    require("template/base.php");
    exit();
}

// Blocco elimina
if(isset($_POST["action"]) && $_POST["action"] == "elimina"){
    // templateParams per mantenere ciò che era stato scritto in caso di errori di inserimento
    $templateParams["form_titolo"] = $_SESSION["form_titolo"] ?? '';
    $templateParams["form_testo"] = $_SESSION["form_testo"] ?? '';
    $templateParams["form_tag"] = $_SESSION["form_tag"] ?? '';

    // pulizia dei dati temporanei della sessione
    unset($_SESSION["form_titolo"], $_SESSION["form_testo"], $_SESSION["form_tag"]);

    // recupero il post da eliminare
    $post = $dbh->getPostById($_POST["idPost"]);

    // controllo l'autorizzazione dell'utente che cerca di eliminare il post (solo proprietario e Admin)
    if(!$post || ($post["autore"] != $_SESSION["idAutore"] && !isAdmin())){
        header("location: login.php");
        exit();
    }

    // elimino il post
    $dbh->deletePostById($_POST["idPost"]);

    // messaggio di conferma e reidirizzamento
    header("Refresh: 3; url=login.php");
    $templateParams["titolo"] = "Spotted-Unibo - Post eliminato";
    $templateParams["nome"] = "login-deletion.php";
    $templateParams["tags"] = $dbh->getTags(3);

    // carico il template comune a tutte le pagine
    require("template/base.php");
    exit();
}

// Blocco nuovo
if(isset($_GET["action"]) && $_GET["action"] == "nuovo"){
    // mostro il form per la creazione di un nuovo post
    $templateParams["titolo"] = "Spotted-Unibo - Nuovo post";
    $templateParams["nome"] = "login-new-post.php";
    $templateParams["tags"] = $dbh->getTags(3);
    $templateParams["ricerca"] =$dbh->getTags();

    // carico il template comune a tutte le pagine
    require("template/base.php");
    exit();
}

// Blocco inserisci
if(isset($_POST["action"]) && $_POST["action"] == "inserisci"){
    // recupero e pulisco i dati del form
    $titolo = trim($_POST["titolo"] ?? '');
    $testo = trim($_POST["testo"] ?? '');
    $tag = intval($_POST["tag"] ?? 0);

    // controllo che tutti i campi siano stati riempiti correttamente
    if(empty($titolo) || empty($testo) || $tag <= 0){
        // uso $_SESSION per mantenere ciò che l'utente aveva già scritto per non perderli in caso di errori
        $_SESSION["form_titolo"] = $titolo;
        $_SESSION["form_testo"] = $testo;
        $_SESSION["form_tag"] = $tag;

        header("location: gestisci.php?action=nuovo&errore=1");
        exit();
    }

    // inserisco il nuovo post nel db
    $dbh->insertPost($titolo, $testo, $tag, $_SESSION["idAutore"]);

    // messaggio di conferma con reindirizzamento
    header("Refresh: 3; url=login.php");
    $templateParams["titolo"] = "Spotted-Unibo - Post pubblicato";
    $templateParams["nome"] = "login-success.php";
    $templateParams["tags"] = $dbh->getTags(3);

    // carico il template comune a tutte le pagine
    require("template/base.php");
    exit();
}

// Blocco modifica (GET)
if(isset($_GET["action"]) && $_GET["action"] == "modifica"){
    // recupero il post da modificare
    $post = $dbh->getPostById($_GET["idPost"]);

    // controllo che la modifica non sia effettuata da un utente che non è l'autore del post
    if(!$post || $post["autore"] != $_SESSION["idAutore"]){
        header("location: login.php");
        exit();
    }

    // mostro il form di modifica
    $templateParams["titolo"] = "Spotted-Unibo - Modifica post";
    $templateParams["nome"] = "login-new-post.php";
    $templateParams["tags"] = $dbh->getTags(3);
    $templateParams["ricerca"] =$dbh->getTags();
    $templateParams["post"] = $post;

    // carico il template comune a tutte le pagine
    require("template/base.php");
    exit();
}


// Blocco modifica (POST)
if(isset($_POST["action"]) && $_POST["action"] == "modifica"){
    // recupero il post da modificare
    $post = $dbh->getPostById($_POST["idPost"]);

    // Controllo che la modifica non sia effettuata da un utente che non è l'autore del post
    if(!$post || $post["autore"] != $_SESSION["idAutore"]){
        header("location: login.php");
        exit();
    }

    // aggiorno il post nel db
    $dbh->updatePost($_POST["idPost"],
                    $_POST["titolo"],
                    $_POST["testo"],
                    $_POST["tag"]
                    );

    // messaggio di conferma e reidirizzamento al post aggiornato
    header("Refresh: 3; url=post.php?idPost=".$_POST["idPost"]);
    $templateParams["titolo"] = "Spotted-Unibo - Post modificato";
    $templateParams["nome"] = "modifica-success.php";
    $templateParams["tags"] = $dbh->getTags(3);

    // carico il template comune a tutte le pagine
    require("template/base.php");
    exit();
}

// se non viene passato nessun idPost, torno alla pagina di gestione
if(!isset($_GET["idPost"])){
    header("location: login.php");
    exit();
}

// visualizzazione principale della pagina di gestione di un post
$templateParams["titolo"] = "Spotted-Unibo - Gestisci post";
$templateParams["nome"] = "login-posts.php";
$templateParams["post"] = $dbh->getPostById($_GET["idPost"]);
$templateParams["risposte"] = $dbh->getRisposteById($_GET["idPost"]);
$templateParams["tags"] = $dbh->getTags(3);

// carico il template comune a tutte le pagine
require("template/base.php");
?>