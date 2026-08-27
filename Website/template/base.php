<!DOCTYPE html>
<html lang ="it">
<head>
    <title><?php echo $templateParams["titolo"]; ?></title>
    <meta charset="UTF-8">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">

    <!--Bootstrap icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
</head>
<body class="container-fluid p-0 overflow-x-hidden bg-light">
    <header class="d-flex justify-content-between align-items-center px-4 py-3 rounded-bottom-3 shadow">
            <h1 class="text-white fw-bold fs-3 mb-0">Spotted Unibo</h1>
            <?php if(isUserLoggedIn()): ?>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-white small">Ciao, <?php echo $_SESSION["nome"]; ?></span>
                    <a href="logout.php" class="btn btn-exit btn-sm" aria-label="Premi per uscire dal tuo account"><i class="bi bi-box-arrow-left" aria-hidden="true"></i> Esci</a>
                </div>
            <?php endif; ?>
    </header>
    <div class="sticky-top bg-white rounded-bottom-3 shadow pt-4 mb-4">
        <div class="row mb-4 mx-0">
            <div class="col-1"></div>
            <nav class="col-10 px-0" aria-label="Navigazione principale">
                <ul class="nav nav-pills nav-blu text-center d-flex">
                    <li class="nav-item col-4 p-2"><a href="home.php" class="nav-link shadow" aria-label="Premi per navigare verso la home"><i class="bi bi-house" aria-hidden="true"></i> Home</a></li>
                    <li class="nav-item col-4 p-2"><a href="archivio.php" class="nav-link shadow" aria-label="Premi per navigare verso l'archivio"><i class="bi bi-archive" aria-hidden="true"></i> Archivio</a></li>
                    <li class="nav-item col-4 p-2"><a href="<?php echo isAdmin() ? 'admin.php' : 'login.php'; ?>"aria-label="Premi per navigare verso il tuo profilo" id="nav-login" 
                                                    class="nav-link shadow"><?php echo isUserLoggedIn() ? '<i class="bi bi-person" aria-hidden="true"></i> Profilo' : '<i class="bi bi-box-arrow-in-right" aria-hidden="true"></i> Login'; ?></a></li>
                </ul>
            </nav>
            <div class="col-1"></div>
        </div>
    </div>
    
    <main>
        <div class="row mx-0">
            <div class="col-1"></div>
            <div class="col-10 px-0">
                <div class="row mx-0">
                    <?php require($templateParams["nome"]); ?>
                    <div class="col-md-4 mb-4">
                        <aside class="border border-secondary bg-white rounded-3 p-4 shadow">
                            <div>
                                <section>
                                    <h3>Tag più utilizzati:</h3>
                                    <ul class="list-unstyled">
                                        <?php foreach($templateParams["tags"] as $tag): ?>
                                            <li><a href="archivio.php?tag=<?php echo $tag['idTag']; ?>" 
                                                class="py-1 text-dark" 
                                                aria-label="Visualizza i post con il tag <?php echo $tag['nomeTag']; ?>, contiene <?php echo $tag['numRichieste']; ?> post.">
                                                <?php echo $tag["nomeTag"]; ?>: <?php echo $tag["numRichieste"]; ?></a></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </section>
                            </div>
                        </aside>
                    </div>
                </div>
            </div>
            <div class="col-1"></div>
        </div>
    </main>
    
    <footer class="d-flex flex-column flex-md-row justify-content-between align-items-center text-center px-4 py-3 rounded-top-3">
        <div class="d-none d-md-block col-md-4"></div>
        <p class="col-12 col-md-4 text-white mb-2 mb-md-0">Spotted Unibo 2025/2026</p>
        <div class="col-12 col-md-4 mt-3">
            <p class="text-white fs-3 mb-1">Contattaci:</p>
            <ul class="list-unstyled">
                <li class="text-white">federico.panzavolta@studio.unibo.it</li>
                <li class="text-white">tommaso.valeriani@studio.unibo.it</li>
            </ul>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    
    <script src="js/script.js"></script>
</body>
</html>