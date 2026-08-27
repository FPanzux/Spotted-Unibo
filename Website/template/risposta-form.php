<?php $post = $templateParams["post"]; ?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="archivio.php" class="text-dark">Archivio</a></li>
            <li class="breadcrumb-item">
                <a href="post.php?idPost=<?php echo $post['idPost']; ?>" class="text-dark">
                    <?php echo $post['titoloPost']; ?>
                </a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Rispondi</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Scrivi qui la tua risposta:</h2>
</div>

<form class="col-md-8" action="risposta.php" method="POST" id="form-risposta">
    <input type="hidden" name="idPost" value="<?php echo $templateParams["idPost"]; ?>" />
    <div class="mb-3">
        <label class="form-label" for="testo">Testo risposta:</label>
        <textarea class="form-control shadow border border-secondary" name="testo" id="testo" rows="14" aria-describedby="erroreTesto"></textarea>
        <div class="invalid-feedback" id="erroreTesto">Inserisci il testo della risposta!</div>
    </div>
    <div class="text-end mb-4">
        <button type="submit" class="btn btn-verde" aria-label="invia risposta"><i class="bi bi-send" aria-hidden="true"></i> Invio</button>
        <input type="hidden" name="action" value="rispondi" />
    </div>
</form>