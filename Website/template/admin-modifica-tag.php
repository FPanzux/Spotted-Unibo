<?php $tag = $templateParams["tag"]; ?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="admin.php" class="text-dark">Pannello di controllo</a></li>
            <li class="breadcrumb-item"><a href="admin-gestisci-tags.php" class="text-dark">Pannello di gestione tags</a></li>
            <li class="breadcrumb-item active">Pannello di modifica tags</li>
            <li class="breadcrumb-item active" aria-current="page"><?php echo $tag['nomeTag']; ?></li>
        </ol>
    </nav>
    <h2 class="fw-bold">Pannello di modifica dei tag</h2>
</div>

<div class="col-md-6 mb-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <label class="form-label" for="nomeTag">Tag:</label>
        <i class="bi bi-hash fs-3" aria-hidden="true"></i>
        <input class="form-control shadow border border-secondary" type="text" id="nomeTag" aria-describedby="erroreTag" value="<?php echo $tag["nomeTag"]; ?>" form="formModifica" name="nomeTag" />
        <div class="invalid-feedback" id="erroreTag">Inserisci il tag!</div>
    </div>
    <div class="d-flex justify-content-end gap-2">
        <?php if($tag["numRichieste"] == 0): ?>
            <!-- 'data-messaggio' serve per rendere dinamico il messaggio mostrato nel modale -->
            <form id="formElimina" action="admin-gestisci-tags.php" method="POST" data-action="elimina" data-messaggio="Sei sicuro di voler eliminare il tag <?php echo $tag['nomeTag']; ?>? L'operazione non è reversibile!">
                <input type="hidden" name="idTag" value="<?php echo $tag["idTag"]; ?>" />
                <input type="hidden" name="action" value="eliminaTag" />
                <button type="submit" class="btn btn-rosso" aria-label="Elimina il tag <?php echo $tag["nomeTag"]; ?>"><i class="bi bi-trash" aria-hidden="true"></i> Elimina tag</button>
            </form>
        <?php else: ?>
            <p class="text-danger">Impossibile eliminare, il tag è associato a <?php echo $tag["numRichieste"]; ?> post.</p>
        <?php endif; ?>
        <form id="formModifica" action="admin-gestisci-tags.php" method="POST">
            <input type="hidden" name="idTag" value="<?php echo $tag["idTag"]; ?>" />
            <input type="hidden" name="action" value="modificaTag" />
            <button type="submit" class="btn btn-verde" aria-label="Salva modifiche apportate al tag selezionato"><i class="bi bi-floppy" aria-hidden="true"></i> Salva modifiche</button>
        </form>
    </div>
</div>

<div class="col-md-2 mb-4"></div>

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
                <button type="button" class="btn btn-rosso" aria-label="Elimina il tag <?php echo $tag["nomeTag"]; ?>" id="conferma-elimina"><i class="bi bi-trash" aria-hidden="true"></i> Elimina</button>
            </div>
        </div>
    </div>
</div>