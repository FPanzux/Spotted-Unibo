<div class="col-md-8 mb-4 border-0 bg-light">
    <div class="d-flex flex-column align-items-center p-0">
        <div class="shadow border border-secondary rounded bg-white p-5">

            <div class="text-center mb-4">
                <p class="mb-1">Spotted Unibo</p>
                <h2 class="small">Crea il tuo account</h2>
            </div>

            <?php if(isset($templateParams["errore"])): ?>
            <div class="alert alert-danger py-2 small">
                <?php echo $templateParams["errore"]; ?>
            </div>
            <?php endif; ?>

            <form action="registrazione.php" method="POST" id="form-registrazione">
                <div class="mb-3 mx-auto" style="max-width: 300px">
                    <label class="form-label small fw-medium" for="nome">Nome:</label>
                    <input class="form-control" type="text" name="nome" id="nome" aria-describedby="erroreNome" placeholder="Il tuo nome" />
                    <div class="invalid-feedback" id="erroreNome">Inserisci il tuo nome.</div>
                </div>
                <div class="mb-3 mx-auto" style="max-width: 300px">
                    <label class="form-label small fw-medium" for="username">Username (email):</label>
                    <input class="form-control" type="email" name="username" id="username" aria-describedby="erroreMail" placeholder="nome@studio.unibo.it" />
                    <div class="invalid-feedback" id="erroreMail">Inserisci un'email valida.</div>
                </div>
                <div class="mb-4 mx-auto" style="max-width: 300px">
                    <label class="form-label small fw-medium" for="password">Password:</label>
                    <div class="input-group">
                        <input class="form-control" type="password" name="password" id="password" aria-describedby="errorePassword" placeholder="••••••••" />
                        <button class="btn btn-blu" type="button" id="toggle-password" aria-label="Mostra o nascondi password">
                            <i class="bi bi-eye" id="icona-occhio" aria-hidden="true"></i>
                        </button>
                    </div>
                    <div class="invalid-feedback d-block" id="errorePassword" style="display:none!important"></div>
                </div>
                <div class="d-grid mb-3 mx-auto" style="max-width: 150px">
                    <input type="hidden" name="action" value="registrati" />
                    <input type="submit" value="Registrati" class="btn btn-blu" />
                </div>
            </form>

            <p class="text-center mt-3 mb-0 small">
                Hai già un account? <a href="login.php" class="text-dark" aria-label="Premi qui per accedere al tuo account">Accedi</a>
            </p>

        </div>
    </div>
</div>