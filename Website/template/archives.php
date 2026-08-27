<div class="mb-4">
    <h2 class="display-1 fw-bold">Archivio</h2>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb" id="breadcrumb-archivio">
            <li class="breadcrumb-item"><a href="archivio.php" class="text-dark">Tutti i post</a></li>
            <?php if(isset($_GET['tag']) && $_GET['tag'] > 0):
                $tagAttivo = array_filter($templateParams['ricerca'], fn($t) => $t['idTag'] === (int)$_GET['tag']);
                $tagAttivo = reset($tagAttivo);
            ?>
                <li class="breadcrumb-item active" aria-current="page">#<?php echo $tagAttivo['nomeTag']; ?></li>
            <?php endif; ?>
        </ol>
    </nav>
</div>
<div class="dropdown mb-4">
    <label class="form-label"><i class="bi bi-filter" aria-hidden="true"></i> Filtra i post:</label>
    <a class="btn btn-prugna dropdown-toggle shadow" aria-label="Seleziona criterio per filtrare i post"
        href="#" role="button" data-bs-toggle="dropdown" data-bs-display="static">
        <span id="tag-label-archivio">Tutti</span>
    </a>
    <ul class="dropdown-menu shadow">
        <li>
            <a class="dropdown-item" href="#" data-id="0" data-nome="Tutti">
                Tutti
            </a>
        </li>
        <?php foreach($templateParams["ricerca"] as $tag_ricerca): ?>
        <li>
            <a class="dropdown-item"
                href="#"
                data-id="<?php echo $tag_ricerca["idTag"]; ?>"
                data-nome="<?php echo $tag_ricerca["nomeTag"]; ?>">
                <?php echo $tag_ricerca["nomeTag"]; ?>
            </a>
        </li>
        <?php endforeach; ?>
    </ul>
</div>

<!-- Contenitore aggiornato da JS -->
<div id="lista-archivio" class="col-md-8 mb-4">
    <?php if(empty($templateParams["posts"])): ?>
        <p class="text-muted">Nessun post trovato per questo tag.</p>
    <?php else: ?>
        <?php foreach($templateParams["posts"] as $post): ?>
            <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm">
                <div>
                    <h3><?php echo $post["titoloPost"]; ?></h3>
                    <p><?php echo $post["dataPost"]; ?> - <?php echo $post["nome"]; ?></p>
                    <p class="anteprima-post"><?php echo $post["anteprimaPost"]; ?></p>
                </div>
                <div class="text-start mx-4">
                    <a href="archivio.php?tag=<?php echo $post['tag']; ?>" class="btn btn-prugna" aria-label="Visualizza i post con il tag <?php echo $post['nomeTag']; ?>">#<?php echo $post["nomeTag"]; ?></a>
                </div>
                <div class="text-end mt-3">
                    <span class="text-muted small me-3">
                        <!-- con la classe bi-chat di bootstrap abbiamo l'icona del baloon vicino al numero delle risposte -->
                        <i class="bi bi-chat" aria-hidden="true"></i> <?php echo $post["numRisposte"]; ?> rispost<?php echo $post["numRisposte"] == 1 ? 'a' : 'e'; /*per modificare tra risposta e risposte */ ?>
                    </span>
                    <a href="post.php?idPost=<?php echo $post['idPost']; ?>&from=archivio" class="btn btn-blu" aria-label="Apri il post <?php echo $post["titoloPost"]; ?>"><i class="bi bi-eye" aria-hidden="true"></i> Apri post</a>
                </div>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</div>