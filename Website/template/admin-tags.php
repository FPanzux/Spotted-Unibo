<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="admin.php" class="text-dark">Pannello di controllo</a></li>
            <li class="breadcrumb-item active" aria-current="page">Pannello di gestione tags</li>
        </ol>
    </nav>
    <h2 class="fw-bold">Pannello di gestione dei tag</h2>
</div>

<div class="col-md-8 mb-4">
    <div class="d-flex align-items-center mb-4">
        <button class="btn btn-blu" id="btnAggiungiTag"><i class="bi bi-plus-circle" aria-hidden="true"></i> Aggiungi tag</button>
        <form action="admin-gestisci-tags.php" method="POST" id="formAggiungiTag" style="display: none;" data-errore="<?php echo isset($_GET['errore']) ? $_GET['errore'] : ''; ?>">
            <div class="d-flex flex-column gap-2">
                <div class="d-flex align-items-center gap-2">
                    <label class="form-label" for="nomeTag">Nuovo:</label>
                    <i class="bi bi-hash fs-3" aria-hidden="true"></i>
                    <input type="hidden" name="action" value="aggiungiTag" />
                    <div class="flex-grow-1">
                        <input class="form-control shadow border border-secondary" type="text" name="nomeTag" id="nomeTag" aria-describedby="erroreTag" placeholder="Nome tag" />
                        <div class="invalid-feedback" id="erroreTag">Inserisci il tag!</div>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-rosso text-nowrap" id="btnAnnullaTag" aria-label="Premi qui per annullare">Annulla</button>
                    <button type="submit" class="btn btn-verde text-nowrap" aria-label="Premi qui per salvare"><i class="bi bi-floppy" aria-hidden="true"></i> Salva</button>
                </div>
            </div>
        </form>
    </div>

    <div class="d-flex flex-wrap gap-2">
        <p class="w-100">Seleziona un tag per modificarlo o eliminarlo:</p>
        <?php foreach($templateParams["allTags"] as $tag): ?>
            <a href="admin-gestisci-tags.php?action=modificaTag&idTag=<?php echo $tag["idTag"]; ?>" class="btn btn-prugna">
                <i class="bi bi-pen" aria-hidden="true"></i>
                #<?php echo $tag["nomeTag"]; ?>
                <span class="badge bg-white text-dark ms-1" aria-hidden="true"><?php echo $tag["numRichieste"]; ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</div>
