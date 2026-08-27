<?php $post = $templateParams["post"] ?? null; ?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="login.php" class="text-dark">Area personale</a></li>
            <?php if($post): ?>
                <li class="breadcrumb-item"><a href="post.php?idPost=<?php echo $post['idPost']; ?>" class="text-dark"><?php echo $post['titoloPost']; ?></a></li>
                <li class="breadcrumb-item active" aria-current="page">Modifica post</li>
            <?php else: ?>
                <li class="breadcrumb-item active" aria-current="page">Nuovo post</li>
            <?php endif; ?>
        </ol>
    </nav>
    <h2 class="fw-bold"><?php echo $post ? 'Modifica il tuo post:' : 'Scrivi qui il tuo post:'; ?></h2>
</div>

<?php if(isset($_GET["errore"])): ?>
    <div class="alert alert-danger py-2 small mb-3">
        Compila tutti i campi e seleziona un tag prima di inviare.
    </div>
<?php endif; ?>

<form class="col-md-8" action="gestisci.php" method="POST" id="form-nuovo-post">
    <?php if($post): ?>
        <input type="hidden" name="idPost" value="<?php echo $post["idPost"]; ?>" />
    <?php endif; ?>
    <div class="mb-3">
        <label class="form-label" for="titolo">Titolo:</label>
        <input class="form-control shadow border border-secondary" type="text" name="titolo" id="titolo" aria-describedby="erroreTitolo" value="<?php echo $post["titoloPost"] ?? $templateParams["form_titolo"] ?? ''; ?>" />
        <div class="invalid-feedback" id="erroreTitolo">Inserisci il titolo!</div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="testo">Testo:</label>
        <textarea class="form-control shadow border border-secondary" name="testo" id="testo" rows="14" aria-describedby="erroreTesto"><?php echo $post["testoPost"] ?? $templateParams["form_testo"] ?? ''; ?></textarea>
        <div class="invalid-feedback" id="erroreTesto">Inserisci il testo!</div>
    </div>
    <div class="dropdown mb-4 mt-4">
        <label class="form-label" for="tag-selezionato">Tag:</label>
        <input type="hidden" name="tag" id="tag-selezionato" value="<?php echo $post["tag"] ?? ''; ?>" />
        <a class="btn btn-prugna dropdown-toggle shadow" href="#" role="button" data-bs-toggle="dropdown" id="tag-label" aria-label="Seleziona tag"><?php echo $post["nomeTag"] ?? $templateParams["form_tag"] ?? 'Seleziona Tag'; ?></a>
        <ul class="dropdown-menu">
            <?php foreach($templateParams["ricerca"] as $tag_reicerca): ?>
            <li>
                <a class="dropdown-item" 
                    href="#"
                    data-id="<?php echo $tag_reicerca["idTag"]; ?>"
                    data-nome="<?php echo $tag_reicerca["nomeTag"]; ?>">
                    <?php echo $tag_reicerca["nomeTag"]; ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>
        <span class="text-danger" id="tag-errore" style="display:none">Attenzione, selezionare un tag</span>
    </div>
    <div class="text-end mb-4">
        <button type="submit" class="btn btn-verde" aria-label="Invia post"><i class="bi bi-send" aria-hidden="true"></i> Invio</button>
        <input type="hidden" name="action" value="<?php echo $post ? 'modifica' : 'inserisci'; ?>" />
    </div>
</form>