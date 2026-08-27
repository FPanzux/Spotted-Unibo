<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="admin.php" class="text-dark">Pannello di controllo</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pannello di moderazione</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Pannello di moderazione dei post</h2>
</div>

<div class="col-md-8 mb-4">
    <?php if(empty($templateParams["posts"])): ?>
        <p class="text-muted">Nessun post presente.</p>
    <?php else: ?>
        <?php foreach($templateParams["posts"] as $post): ?>
            <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm">
                <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                    <div>
                        <h3 class="mb-1"><?php echo $post["titoloPost"]; ?></h3>
                        <small class="text-muted">
                            <?php echo $post["nome"]; ?> · 
                            #<?php echo $post["nomeTag"]; ?> · 
                            <i class="bi bi-chat" aria-hidden="true"></i> <?php echo $post["numRisposte"]; ?> ·
                            <?php if($post["soddisfatta"]): ?>
                                <span class="text-success"><i class="bi bi-check-circle-fill" aria-hidden="true"></i> Soddisfatto</span>
                            <?php else: ?>
                                <span class="text-danger"><i class="bi bi-x-circle-fill" aria-hidden="true"></i> Non soddisfatto</span>
                            <?php endif; ?>
                        </small>
                    </div>
                    <div class="d-flex gap-2 justify-content-end">
                        <a href="admin-gestisci-moderation-post.php?idPost=<?php echo $post['idPost']; ?>" class="btn btn-blu btn-sm" aria-label="Apri il post <?php echo $post["titoloPost"]; ?>">
                            <i class="bi bi-eye" aria-hidden="true"></i> Apri
                        </a>
                        <form action="admin-gestisci-moderation.php" method="POST" data-action="elimina" data-messaggio="Sei sicuro di voler eliminare questo post? L'operazione non è reversibile!">
                            <input type="hidden" name="idPost" value="<?php echo $post['idPost']; ?>">
                            <input type="hidden" name="action" value="elimina">
                            <button type="submit" class="btn btn-rosso btn-sm" aria-label="Elimina il post <?php echo $post["titoloPost"]; ?>">
                                <i class="bi bi-trash" aria-hidden="true"></i> Elimina
                            </button>
                        </form>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<!-- Modale conferma eliminazione post -->
<div class="modal fade" id="modaleElimina" tabindex="-1" aria-labelledby="labelModaleElimina" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="labelModaleElimina">Conferma eliminazione</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <div class="modal-body">
                Sei sicuro di voler eliminare questo post? L'operazione non è reversibile!
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-blu" aria-label="Premi qui per annullare" data-bs-dismiss="modal">Annulla</button>
                <button type="button" class="btn btn-rosso" aria-label="Elimina il post <?php echo $post["titoloPost"]; ?>" id="conferma-elimina">Elimina</button>
            </div>
        </div>
    </div>
</div>