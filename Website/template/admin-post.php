<?php $post = $templateParams["post"]; ?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="admin.php" class="text-dark">Pannello di controllo</a></li>
            <li class="breadcrumb-item"><a href="admin-gestisci-moderation.php" class="text-dark">Pannello di moderazione</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $post["titoloPost"]; ?></li>
        </ol>
    </nav>
    <h2 class="fw-bold">Post:</h2>
</div>

<div class="col-md-8 mb-4">
    <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm">
        <div>
            <h3><?php echo $post["titoloPost"]; ?></h3>
            <p><?php echo $post["dataPost"]; ?> · <?php echo $post["nome"]; ?></p>
            <p><?php echo $post["testoPost"]; ?></p>
        </div>
        <div class="text-start mx-4">
            <a href="archivio.php?tag=<?php echo $post['tag']; ?>" class="btn btn-prugna" >
                #<?php echo $post["nomeTag"]; ?>
            </a>
        </div>
        <div class="text-end mt-3">
            <!-- 'data-messaggio' serve per rendere dinamico il messaggio mostrato nel modale -->
            <form action="admin-gestisci-moderation-post.php" method="POST" data-action="elimina" data-messaggio="Sei sicuro di voler eliminare questo post? L'operazione non è reversibile!">
                <input type="hidden" name="idPost" value="<?php echo $post['idPost']; ?>">
                <input type="hidden" name="action" value="elimina-post">
                <button type="submit" class="btn btn-rosso" aria-label="Elimina il post <?php echo $post["titoloPost"]; ?>"><i class="bi bi-trash" aria-hidden="true"></i> Elimina post</button>
            </form>
        </div>
    </article>

    <h2 class="fw-bold fs-2 mb-4">Risposte:</h2>

    <?php if(empty($templateParams["risposte"])): ?>
        <p class="text-muted">Ancora nessuna risposta.</p>
    <?php else: ?>
        <?php foreach($templateParams["risposte"] as $risposta): ?>
            <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="fs-4"><?php echo $risposta["nome"]; ?></p>
                        <p class="text-muted small"><?php echo $risposta["dataRisposta"]; ?></p>
                        <p><?php echo $risposta["testoRisposta"]; ?></p>
                    </div>
                    <!-- 'data-messaggio' serve per rendere dinamico il messaggio mostrato nel modale -->
                    <form action="admin-gestisci-moderation-post.php" method="POST" class="ms-3" data-action="elimina" data-messaggio="Sei sicuro di voler eliminare questa risposta? L'operazione non è reversibile!">
                        <input type="hidden" name="idRisposta" value="<?php echo $risposta['idRisposta']; ?>">
                        <input type="hidden" name="idPost" value="<?php echo $post['idPost']; ?>">
                        <input type="hidden" name="action" value="elimina-risposta">
                        <button type="submit" class="btn btn-rosso btn-sm" aria-label="Elimina risposta"><i class="bi bi-trash" aria-hidden="true"></i></button>
                    </form>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modale conferma eliminazione post o risposta -->
<div class="modal fade" id="modaleElimina" tabindex="-1" aria-labelledby="labelModaleElimina" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="labelModaleElimina">Conferma eliminazione</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <div class="modal-body">
                Sei sicuro di voler procedere? L'operazione non è reversibile!
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-blu" aria-label="Premi qui per annullare" data-bs-dismiss="modal">Annulla</button>
                <button type="button" class="btn btn-rosso" aria-label="Elimina l'elemento selezionato" id="conferma-elimina">Elimina</button>
            </div>
        </div>
    </div>
</div>