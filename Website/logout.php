<?php
require_once("bootstrap.php");
// termino la sessione corrente dell'utente
session_destroy();
// reindirizzo alla pagina di login dopo il logout
header("location: login.php");
exit();
?>