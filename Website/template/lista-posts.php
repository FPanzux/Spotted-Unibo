<div class="mb-4">
    <p class="display-1 fw-bold">Benvenuti su Spotted</p>
    <h2 class="display-5 fw-bold">Bacheca</h2>
    <p class="fs-3 mt-4">I post non soddisfatti da più tempo:</p>
</div>

<div class="col-md-8 mb-4">
    <?php foreach($templateParams["posts"] as $post): ?>
        <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm">
            <div>
                <h3><?php echo $post["titoloPost"] ?></h3>
                <p class=""><?php echo $post["dataPost"]; ?> - <?php echo $post["nome"]; ?></p>
                <p class="anteprima-post"><?php echo $post["anteprimaPost"]; ?></p>
            </div>
            <div class="text-start mx-4"><a href="archivio.php?tag=<?php echo $post['tag']; ?>" class="btn btn-prugna" aria-label="Visualizza i post con il tag <?php echo $post['nomeTag']; ?>">#<?php echo $post["nomeTag"] ?></a></div>
            <div class="text-end mt-3">
                <span class="text-muted small me-3">
                    <!-- con la classe bi-chat di bootstrap abbiamo l'icona del baloon vicino al numero delle risposte -->
                    <i class="bi bi-chat" aria-hidden="true"></i> <?php echo $post["numRisposte"]; ?> rispost<?php echo $post["numRisposte"] == 1 ? 'a' : 'e'; /*per modificare tra risposta e risposte */ ?>
                </span>
                <a href="post.php?idPost=<?php echo $post['idPost']; ?>" class="btn btn-blu" aria-label="Apri il post <?php echo $post["titoloPost"]; ?>"><i class="bi bi-eye" aria-hidden="true"></i> Apri post</a>
            </div>
        </article>
    <?php endforeach; ?>
</div> 