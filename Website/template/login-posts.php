<?php $post = $templateParams["post"]; ?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="login.php" class="text-dark">Area personale</a></li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $post["titoloPost"]; ?></li>
        </ol>
    </nav>
    <h2 class="fw-bold mb-4">Post:</h2>
    <a href="gestisci.php?action=modifica&idPost=<?php echo $post["idPost"]; ?>" class="btn btn-blu"><i class="bi bi-pen" aria-hidden="true"></i> Modifica post</a>
</div>

<div class="col-md-8 mb-4">
    <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm">
        <div>
            <h3><?php echo $post["titoloPost"]; ?></h3>
            <p><?php echo $post["dataPost"]; ?> - <?php echo $post["nome"]; ?></p>
            <p><?php echo $post["testoPost"]; ?></p>
        </div>
        <div class="text-start mx-4">
            <a href="#" class="btn btn-prugna">#<?php echo $post["nomeTag"]; ?></a>
        </div>
        <div class="text-end mt-3">
            <form action="gestisci.php" method="POST" data-action="soddisfatto" data-soddisfatto="<?php echo $post["soddisfatta"]; ?>">
                <input type="hidden" name="idPost" value="<?php echo $post["idPost"]; ?>">
                <input type="hidden" name="action" value="soddisfatto" />
                <button type="submit" class="btn btn-blu"><i class="bi bi-check-lg" aria-hidden="true"></i> Richiesta soddisfatta</button>
            </form>
        </div>
    </article>

    <form class="text-end mb-4" action="gestisci.php" method="POST" data-action="elimina" data-messaggio="Sei sicuro di voler eliminare questo post? L'operazione non è reversibile!">
        <input type="hidden" name="idPost" value="<?php echo $post["idPost"]; ?>">
        <input type="hidden" name="action" value="elimina" />
        <button type="submit" class="btn btn-rosso"><i class="bi bi-trash" aria-hidden="true"></i> Elimina post</button>
    </form>

    <h2 class="fw-bold">Risposte:</h2>

    <?php foreach($templateParams["risposte"] as $risposta): ?>
        <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm">
            <div>
                <p class="fs-4"><?php echo $risposta["nome"]; ?></p>
                <p class="text-muted small"><?php echo $risposta["dataRisposta"]; ?></p>
                <p><?php echo $risposta["testoRisposta"]; ?></p>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<!-- Modale conferma eliminazione -->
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
                <button type="button" class="btn btn-rosso" aria-label="Premi qui per eliminare il post" id="conferma-elimina">Elimina</button>
            </div>
        </div>
    </div>
</div>

    <!-- Modale conferma post soddisfatto -->
<div class="modal fade" id="modaleSoddisfatto" tabindex="-1" aria-labelledby="labelModaleSoddisfatto" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="labelModaleSoddisfatto">Conferma richiesta soddisfatta</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <div class="modal-body">Confermi che la richiesta sia stata soddisfatta? Il post verrà spostato tra quelli conclusi. L'operazione non è reversibile.</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-blu" aria-label="Premi qui per annullare" data-bs-dismiss="modal">Annulla</button>
                <button type="button" class="btn btn-rosso" aria-label="Premi qui per confermare la richiesta del post come soddisfatta" id="conferma-soddisfatto">Conferma</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modaleAlrSoddisfatto" tabindex="-1" aria-labelledby="labelModaleAlrSoddisfatto" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="labelModaleAlrSoddisfatto">Operazione non disponibile</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Chiudi"></button>
            </div>
            <div class="modal-body">Non è possibile rimuovere il post dall'elenco dei post soddisfatti</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-blu" aria-label="Premi qui per chiudere la finestra di dialogo" data-bs-dismiss="modal">Chiudi</button>
            </div>
        </div>
    </div>
</div>