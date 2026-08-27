
// inizializzo il menù a tendina per la selezione dei tag
function inizializzaDropdownTag() {
    // seleziono tutti gli elementi del menù che rappresentano un tag
    document.querySelectorAll('.dropdown-item[data-id]').forEach(function(item) {
        // al momento del click da parte dell'utente, aggiorno il tag selezionato
        item.addEventListener('click', function(e) {
            e.preventDefault();

            // salvo l'id del tag nel campo hidden del form
            const inputHidden = document.getElementById('tag-selezionato');
            if(inputHidden) inputHidden.value = this.dataset.id;

            // aggiorno l'etichetta del dropdown con il nome del tag selezionato
            const label = document.getElementById('tag-label');
            if(label) label.textContent = this.dataset.nome;
        });
    });
}

// inizializzo il menù dei tag al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaDropdownTag();
});

// inizializzo il filtro dei post presenti nell'archivio
function inizializzaFiltroArchivio() {
    // recupero il contenitore con l'elenco dei post
    const contenitore = document.getElementById('lista-archivio');
    if(!contenitore) return; // siamo in una pagina diversa dall'archivio

    // associo ad ogni tag del menù un evento quando esso viene cliccato dall'utente
    document.querySelectorAll('.dropdown-item[data-id]').forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const idTag  = this.dataset.id;
            const nome   = this.dataset.nome;

            // aggiorno label del dropdown
            document.getElementById('tag-label-archivio').textContent = nome;

            // aggiorno breadcrumb
            const breadcrumb = document.getElementById('breadcrumb-archivio');
            if(breadcrumb) {
                breadcrumb.innerHTML = idTag == 0
                    ? '<li class="breadcrumb-item active">Tutti i post</li>'
                    : `<li class="breadcrumb-item"><a href="archivio.php" class="text-dark">Tutti i post</a></li>
                    <li class="breadcrumb-item active" aria-current="page">#${nome}</li>`;
            }

            // chiamata al backend, chiedo al server i post filtrati tramite chiamata AJAX
            fetch(`archivio.php?ajax=1&tag=${idTag}`)
                .then(res => res.json())
                .then(posts => {
                    // aggiorno dinamicamente l'elenco dei post
                    contenitore.innerHTML = posts.length === 0
                        ? '<p class="text-muted">Nessun post trovato per questo tag.</p>'
                        : posts.map(post => `
                            <article class="border border-secondary bg-white rounded-3 p-4 mb-4 shadow-sm">
                                <div>
                                    <h3>${post.titoloPost}</h3>
                                    <p>${post.dataPost} - ${post.nome}</p>
                                    <p>${post.anteprimaPost}</p>
                                </div>
                                <div class="text-start mx-4">
                                    <a href="archivio.php?tag=${post.tag}" class="btn btn-prugna" aria-label="Visualizza i post con il tag ${post.nomeTag}">#${post.nomeTag}</a>
                                </div>
                                <footer class="text-end">
                                    <span class="text-muted small me-3">
                                        <i class="bi bi-chat"></i> ${post.numRisposte} rispost${post.numRisposte == 1 ? 'a' : 'e' /*per modificare tra risposta e risposte */}
                                    </span>
                                    <a href="post.php?idPost=${post.idPost}&from=archivio" class="btn btn-blu" aria-label="Apri il post ${post.titoloPost}"><i class="bi bi-eye" aria-hidden="true"></i> Apri post</a>
                                </footer>
                            </article>
                        `).join('');
                })
                .catch(() => {
                    // mostro un messaggio in caso di errore
                    contenitore.innerHTML = '<p class="text-danger">Errore nel caricamento dei post.</p>';
                });
        });
    });
}

// inizializzo il filtro dell'archivio al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaFiltroArchivio();
});

// inizializza la funzione che permette di mostrare o nascondere la password
function inizializzaTogglePassword() {
    // recupero il pulsante per la visualizzazione della password
    const toggle = document.getElementById('toggle-password');

    if(toggle === null) return; // controllo che il pulsante esista
    // recupero il campo password e l'icona associata
    const passwordInput = document.getElementById('password');
    const icona = document.getElementById('icona-occhio');

    // alterna la visibilità della password quando l'utente clicca
    toggle.addEventListener('click', function() {
        // mostra password e aggiorna l'icona sul pulsante
        if(passwordInput.type === 'password') {
            passwordInput.type = 'text';
            icona.classList.remove('bi-eye');
            icona.classList.add('bi-eye-slash');
        } else { // nasconde la password e ripristina l'icona iniziale
            passwordInput.type = 'password';
            icona.classList.remove('bi-eye-slash');
            icona.classList.add('bi-eye');
        }
    });
}

// inizializzo il pulsante di visualizzazione della password al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaTogglePassword();
});

// inizializzo la validazione del form per la creazione di un nuovo post o la modifica di un post esistente
function inizializzaValidazioneNuovoPost() {
    // recupero il form di inserimento
    const form = document.getElementById('form-nuovo-post');
    if(form === null) return; // verifico che il form sia presente

    // eseguo la validazione al momento dell'invio del form
    form.addEventListener('submit', function(e) {
        let valido = true;
        // controllo che i campi obbligatori non siano vuoti
        const campi = ['titolo', 'testo'];
        campi.forEach(function(nomeCampo) {
            const campo = document.getElementById(nomeCampo);
            if(campo.value.trim() === '') {
                campo.classList.add('is-invalid');
                valido = false;
            } else {
                campo.classList.remove('is-invalid');
                campo.classList.add('is-valid');
            };
        });

        // verifico che sia stato selezionato un tag
        const tagSelezionato = document.getElementById('tag-selezionato');
        const tagErrore = document.getElementById('tag-errore');
        if(tagSelezionato.value === '') {
            tagErrore.style.display = 'inline';
            valido = false;
        } else {
            tagErrore.style.display = 'none';
        }

        // impedisco l'invio del form nel caso in cui la validazione non è stata superata
        if(!valido) e.preventDefault();
    });
}

// inizializzo la validazione del form al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaValidazioneNuovoPost();
});

// inizializzo la conferma di eliminazione tramite modale
function inizializzaConfermaElimina() {
    // recupero tutti i form che permettono l'eliminazione
    const forms = document.querySelectorAll('form[data-action="elimina"]');
    if(forms.length === 0) return; // controllo ci siano form di eliminazione nella pagina

    // recupero il modale di conferma eliminazione
    const modaleEl = document.getElementById('modaleElimina');
    if(!modaleEl) return; // il modale non esiste in questa pagina

    // inizializzo il modale di bootstrap
    const modale = new bootstrap.Modal(modaleEl);
    const btnConferma = document.getElementById('conferma-elimina');
    if(!btnConferma) return; // controllo che il pulsante di conferma esista
    
    let formDaInviare = null;

    // intercetto il submit e mostro il modale invece di inviare
    forms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            formDaInviare = form;

            // aggiorna il messaggio del modale dal data-messaggio del form
            const modaleBody = modaleEl.querySelector('.modal-body');
            if(modaleBody && form.dataset.messaggio) {
                modaleBody.textContent = form.dataset.messaggio;
            }

            // mostro il modale di conferma
            modale.show();
        });
    });

    // solo se l'utente clicca "Elimina" nel modale, invio il form
    btnConferma.addEventListener('click', function() {
        modale.hide();
        if(formDaInviare) formDaInviare.submit();
    });
}

// inizializzo la conferma di eliminazione al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaConfermaElimina();
});

// inizializzo la validazione del form di registrazione
function inizializzaValidazioneRegistrazione() {
    // recupero il form di registrazione
    const form = document.getElementById('form-registrazione');
    if(!form) return; // controllo che il form esista

    // controllo i campi obbligatori prima dell'invio del form
    form.addEventListener('submit', function(e) {
        let valido = true;
        // verifico che nessun campo sia vuoto
        ['nome', 'username', 'password'].forEach(function(id) {
            const campo = document.getElementById(id);
            if(campo.value.trim() === '') {
                // mostro l'errore sul campo vuoto
                campo.classList.add('is-invalid');
                valido = false;
            } else {
                // rimuovo l'errore dal campo compilato
                campo.classList.remove('is-invalid');
            }
        });
        // se la compilazione non è valida, blocco l'invio del form
        if(!valido) e.preventDefault();
    });
}

// inizializzo la validazione del form al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaValidazioneRegistrazione();
});

// inizializzo la conferma della soddisfazione del post
function inizializzaConfermaSoddisfatto() {
    // recupero il form per segnare il post come soddisfatto
    const form = document.querySelector('form[data-action="soddisfatto"]');
    if(form === null) return; // controllo che il form esista

    // controllo se il post è già stato segnato come soddisfatto
    const alrSoddisfatto = form.dataset.soddisfatto === "1";

    // inizializzo i modali di conferma
    const modaleConferma = new bootstrap.Modal(document.getElementById('modaleSoddisfatto'));
    const modaleAlrSoddisfatto = new bootstrap.Modal(document.getElementById('modaleAlrSoddisfatto'));
    const btnConferma = document.getElementById('conferma-soddisfatto');

    // intervetto l'invio del form e mostro il modale corretto
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        if(alrSoddisfatto) {
            // mostro il messaggio se il post è già stato soddisfatto
            modaleAlrSoddisfatto.show();
        } else {
            // mostro la richiesta di conferma
            modaleConferma.show();
        }
    });

    // invio il form solo dopo la conferma dell'utente
    btnConferma.addEventListener('click', function(e) {
        modaleConferma.hide();
        form.submit();
    });
}

// inizializzo la conferma di soddisfazione del post al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaConfermaSoddisfatto();
});

// inizializzo il filtro dei post soddisfatti
function inizializzaFiltroSoddisfatto() {
    // recupero il contenitore dei post
    const contenitore = document.getElementById('post-container');
    if(!contenitore) return; // controllo che il contenitore esista

    // recupero le opzioni del filtro presenti nel dropdown
    const dropdownItems = document.querySelectorAll('.dropdown-item[data-nome]');

    // associo ad ogni opzione un evento al momento del click
    dropdownItems.forEach(function(item) {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            
            // recupero il filtro selezionato dall'utente
            const nomeFiltro = this.dataset.nome;
            const posts = document.querySelectorAll('#post-container article');

            // mostro solo i post che rispettano il filtro scelto dall'utente
            posts.forEach(function(post) {
                const soddisfatta = post.dataset.soddisfatta;

                if (nomeFiltro === 'solvedRequests') {
                    post.style.display = soddisfatta === "1" ? 'block' : 'none';
                } else if (nomeFiltro === 'unsolvedRequests') {
                    post.style.display = soddisfatta === "0" ? 'block' : 'none';
                } else {
                    // mostro tutti i post senza filtro
                    post.style.display = 'block';
                }
            });

            // aggiorno l'etichetta del dropdown con il filtro selezionato
            if(this.dataset.nome === 'solvedRequests') {
                document.getElementById('tag-label').textContent = 'Soddisfatti';
            } else if (this.dataset.nome === 'unsolvedRequests') {
                document.getElementById('tag-label').textContent = 'Non soddisfatti';
            } else {
                document.getElementById('tag-label').textContent = 'Filtra';
            }
        });
    });
}

// inizializzo il filtro soddisfatti el caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaFiltroSoddisfatto();
});

// inizializzo il form per l'aggiunta di un nuovo tag
function inizializzaFormNuovoTag() {
    // recupero il pulsante per mostrare il form
    const btnAggiungi = document.getElementById('btnAggiungiTag');
    if(!btnAggiungi) return; // controllo che il pulsante esista

    // recupero il form e il pulsante di annullamento
    const formAggiungi = document.getElementById('formAggiungiTag');
    const btnAnnulla = document.getElementById('btnAnnullaTag');
    const input = document.getElementById('nomeTag');
    const errore = formAggiungi.dataset.errore;

    // se c'è un errore dal server, apri il form e mostra l'errore
    if(errore === 'duplicato') {
        formAggiungi.style.display = 'block';
        btnAggiungi.style.display = 'none';
        input.classList.add('is-invalid');
        document.getElementById('erroreTag').textContent = 'Esiste già un tag con questo nome.';
    }

    // mostro il form quando l'utente clicca sul pulsante aggiungi
    btnAggiungi.addEventListener('click', function() {
        formAggiungi.style.display = 'block';
        btnAggiungi.style.display = 'none';
    });

    // nascondo il form e resetto i dati quando l'utente preme annulla
    btnAnnulla.addEventListener('click', function() {
        formAggiungi.reset();
        formAggiungi.style.display = 'none';
        btnAggiungi.style.display = 'block';
    
        // rimuovo gli stati di validazione dal campo 'nome'
        document.getElementById('nomeTag').classList.remove('is-invalid');
        document.getElementById('nomeTag').classList.remove('is-valid');
        input.classList.remove('is-invalid');
        input.classList.remove('is-valid');
    });
}

// inizializzo il form nuovo tag al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaFormNuovoTag();
});

// inizializzo la validazione del form per l'aggiunta di un nuovo tag
function inizializzaValidazioneNuovoTag() {
    // recupero il form di aggiunta tag
    const form = document.getElementById('formAggiungiTag');
    if(!form) return; // controllo che il form esista

    // recupero il campo del nome tag
    const input = document.getElementById('nomeTag');

    // controllo il campo prima dell'invio del form
    form.addEventListener('submit', function(e) {
    let valido = true;

        if(input.value.trim() === '') {
            // mostro errore in caso il campo 'nome' sia vuoto
            input.classList.add('is-invalid');
            valido = false;
        } else {
            // mostro la validazione corretta del campo
            input.classList.remove('is-invalid');
            input.classList.add('is-valid');
        }

        // se il campo non è valido, blocco l'invio
        if(!valido) e.preventDefault();
    });
}

// inizializzo la validazione del nuovo tag al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaValidazioneNuovoTag();
});

// inizializzo la validazione del form per l'invio di una risposta
function inizializzaValidazioneRisposta() {
    // recupero il form della risposta
    const form = document.getElementById('form-risposta');
    if(!form) return; // controllo che il form esista

    // controllo il campo risposta prima dell'invio del form
    form.addEventListener('submit', function(e) {
        let valido = true;

        // recupero il campo del testo della risposta
        const campoRisposta = document.getElementById('testo');
        if(campoRisposta.value.trim() === '') {
            // se il campo è vuoto, mostro l'errore
            campoRisposta.classList.add('is-invalid');
            valido = false;
        } else {
            // alterimenti, mostro la validazione corretta del campo
            campoRisposta.classList.remove('is-invalid');
            campoRisposta.classList.add('is-valid');
        }

        // se il campo non e valido, blocco l'invio del form
        if(!valido) e.preventDefault();
    });
}

// inizializzo la validazione della risposta al caricamento della pagina
document.addEventListener('DOMContentLoaded', function() {
    inizializzaValidazioneRisposta();
});