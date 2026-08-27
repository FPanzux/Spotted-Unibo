<?php 
$post = $templateParams["post"];
$from = $templateParams["from"] ?? "home"; // controllo da dove viene aperto il post per aggiornare la breadcrumb di conseguenza
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <?php if($from === "archivio"): ?>
                <li class="breadcrumb-item"><a href="archivio.php" class="text-dark">Archivio</a></li>
            <?php elseif($from === "profilo"): ?>
                <li class="breadcrumb-item"><a href="login.php" class="text-dark">Profilo</a></li>
            <?php else: ?>
                <li class="breadcrumb-item"><a href="home.php" class="text-dark">Home</a></li>
            <?php endif; ?>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $post["titoloPost"]; ?></li>
        </ol>
    </nav>
    <h2 class="fw-bold">Post:</h2>
</div>

<div class="col-md-8 mb-4">
    <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm">
        <div>
            <h3><?php echo $post["titoloPost"]; ?></h3>
            <p><?php echo $post["dataPost"]; ?> - <?php echo $post["nome"]; ?></p>
            <p><?php echo $post["testoPost"]; ?></p>
        </div>
        <div class="text-start mx-4">
            <a href="archivio.php?tag=<?php echo $post['tag']; ?>" class="btn btn-prugna" aria-label="Visualizza i post con il tag <?php echo $post['nomeTag']; ?>">#<?php echo $post["nomeTag"]; ?></a>
        </div>
        <div class="text-end">
            <?php if(isUserLoggedIn()): ?>
                <a href="risposta.php?idPost=<?php echo $post["idPost"]; ?>" class="btn btn-blu"><i class="bi bi-chat" aria-hidden="true"></i> Rispondi</a>
            <?php else: ?>
                <a href="login.php" class="btn btn-blu">Accedi per rispondere</a>
            <?php endif; ?>
        </div>
    </article>

    <h2 class="fw-bold fs-2 mb-4">Risposte:</h2>

    <?php if(empty($templateParams["risposte"])): ?>
        <p class="text-muted">Ancora nessuna risposta.</p>
    <?php else: ?>
        <?php foreach($templateParams["risposte"] as $risposta): ?>
            <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm">
                <div>
                    <p class="fs-4"><?php echo $risposta["nome"]; ?></p>
                    <p class="text-muted small"><?php echo $risposta["dataRisposta"]; ?></p>
                    <p><?php echo $risposta["testoRisposta"]; ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>