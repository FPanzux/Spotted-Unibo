<div class="col-md-8 mb-4 border-0 bg-light">
    <div class="d-flex flex-column align-items-center p-0">
        <div class="shadow border border-secondary rounded bg-white p-5">

            <div class="text-center mb-4">
                <p class="mb-1">Spotted Unibo</p>
                <h2 class="small">Accedi al tuo account</h2>
            </div>

            <?php if(isset($templateParams["errorelogin"])): ?>
            <div class="alert alert-danger py-2 small">
                <?php echo $templateParams["errorelogin"]; ?>
            </div>
            <?php endif; ?>

            <?php if(isset($_GET["registrato"])): ?>
            <div class="alert alert-success py-2 small">Registrazione completata! Ora puoi accedere.</div>
            <?php endif; ?>

            <form action="#" method="POST">
                <div class="mb-3 mx-auto" style="max-width: 300px">
                    <label class="form-label small fw-medium" for="username">Username (email):</label>
                    <input class="form-control" type="text" name="username" id="username" placeholder="Il tuo username" />
                </div>
                <div>
                    <label class="form-label small fw-medium" for="password">Password:</label>
                </div>
                <div class="input-group mb-4 mx-auto" style="max-width: 300px">
                    <input class="form-control" type="password" name="password" id="password" placeholder="••••••••" />
                    <button class="btn btn-blu" type="button" id="toggle-password" aria-label="Mostra o nascondi password">
                        <i class="bi bi-eye" id="icona-occhio" aria-hidden="true"></i>
                    </button>
                </div>
                <div class="d-grid mb-3 mx-auto" style="max-width: 150px">
                    <input type="submit" value="Accedi" class="btn btn-blu" />
                </div>
            </form>

            <p class="text-center mt-3 mb-0 small">
                Prima volta? <a href="registrazione.php" class="text-dark" aria-label="Premi qui per registrare il tuo account">Registrati</a>
            </p>

        </div>
    </div>
</div>