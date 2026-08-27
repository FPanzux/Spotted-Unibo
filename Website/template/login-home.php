<div class="mb-4">
    <p class="display-1 fw-bold">Ciao</p>
    <p class="display-5">Benvenuto nella tua area personale</p>
    <div>
        <a href="gestisci.php?action=nuovo" class="btn btn-blu mt-4"><i class="bi bi-pen" aria-hidden="true"></i> Scrivi un post</a>
        <div class="dropdown mb-4 mt-4">
            <label class="form-label" for="filtro-post" aria-label="filtra i tuoi post"><i class="bi bi-filter" aria-hidden="true"></i> Filtra i tuoi post:</label>
            <input type="hidden" name="tag" id="filtro-post" value="" />
            <a class="btn btn-prugna dropdown-toggle shadow" aria-label="seleziona criterio per filtrare i tuoi post" href="#" role="button" data-bs-toggle="dropdown" id="tag-label">Filtra</a>
            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="#" data-nome="all">Tutti i post</a>
                </li>
                <li>
                    <a class="dropdown-item" href="#" data-nome="solvedRequests">Richieste soddisfatte</a>
                </li>
                <li>
                    <a class="dropdown-item" href="#" data-nome="unsolvedRequests">Richieste non soddisfatte</a>
                </li>
            </ul>
        </div>
    </div>
    <h2 class="fw-bold mt-4">I tuoi post:</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item active">Area personale</li>
            <li class="breadcrumb-item active" aria-current="page">I miei post</li>
        </ol>
    </nav>
</div>

<div id="post-container" class="col-md-8 mb-4">
    <?php foreach($templateParams["posts"] as $post): ?>
        <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm" data-soddisfatta="<?php echo $post["soddisfatta"]; ?>">
            <div>
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="mb-2"><?php echo $post["titoloPost"]; ?></h3>
                    <?php if($post["soddisfatta"]): ?>
                        <i class="bi bi-check-circle-fill text-success fs-4" role="img" aria-label="Richiesta soddisfatta"></i>
                    <?php else: ?>
                        <i class="bi bi-x-circle-fill text-danger fs-4" role="img" aria-label="Richiesta non soddisfatta"></i>
                    <?php endif; ?>
                </div>
                <p><?php echo $post["dataPost"]; ?> - <?php echo $post["nome"]; ?></p>
                <p class="anteprima-post"><?php echo $post["anteprimaPost"]; ?></p>
            </div>
            <div class="text-start mx-4"><a href="archivio.php?tag=<?php echo $post['tag']; ?>" class="btn btn-prugna" aria-label="Visualizza i post con il tag <?php echo $post['nomeTag']; ?>">#<?php echo $post["nomeTag"]; ?></a></div>
            <div class="text-end mt-3">
                <span class="text-muted small me-3">
                    <!-- con la classe bi-chat di bootstrap abbiamo l'icona del baloon vicino al numero delle risposte -->
                    <i class="bi bi-chat" aria-hidden="true"></i> <?php echo $post["numRisposte"]; ?> rispost<?php echo $post["numRisposte"] == 1 ? 'a' : 'e'; /*per modificare tra risposta e risposte */ ?>
                </span>
                <a href="gestisci.php?idPost=<?php echo $post["idPost"]; ?>&from=profilo" class="btn btn-blu" aria-label="Apri il post <?php echo $post["titoloPost"]; ?>"><i class="bi bi-eye" aria-hidden="true"></i> Apri post</a>
            </div>
        </article>
    <?php endforeach; ?>
</div>
