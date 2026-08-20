
console.log("✅ recherche.js chargé"); 

// Point d'entrée principal : initialise les handlers une fois le DOM prêt.
$(function() { 
    // Affiche ou retire le badge utilisateur selon le pseudo fourni.
    function setUserBadge(pseudo) {
        var area = $('.user-area');
        if (!area.length) {
            return;
        }
        if (!pseudo) {
            area.empty();
            return;
        }
        var badge = $('<div class="user-badge"></div>').text(pseudo);
        var logoutBtn = $('<button id="logout-btn" class="btn btn-outline-light btn-sm">Déconnexion</button>');
        area.empty().append(badge, logoutBtn);
    }
    // Navigation AJAX : charge la page sans rechargement complet.
    $(document).on('click', '.ajax-nav', function(e) {
        e.preventDefault();
        
        var urlCible = $(this).data('url') || $(this).attr('href');
        if (!urlCible) return false;
        // Mémorise la dernière navigation
        window.lastNavUrl = urlCible;
        // Cache le bandeau lors du changement de page
        $('#notification-message').text('');
        $('#notification-banner').hide().removeClass('success warning error info');
        console.log("NAV AJAX -> " + urlCible);
        $.ajax({
            url: urlCible,
            dataType: 'html',
            success: function(html) {
               //  On cherche dans le HTML reçu la div #page-content
                //    et on récupère son contenu interne
                var newContent = $(html).find('#page-content').first().html();
                if (newContent === undefined || newContent === null) {
                    
                    newContent = html;
                }
                if (newContent && newContent.trim() !== '') {
                    $('#page-content').html(newContent);
                    var cleanUrl = urlCible.replace(/([&?])nav=1&?/, '$1').replace(/[?&]$/, '');
                    window.history.pushState({}, '', cleanUrl);
                    return;
                }
                console.warn("NAV AJAX: aucun contenu remplacé");
            },
            error: function() {
                console.error("NAV AJAX: erreur de chargement");
            }
        });
        return false;
    });

    // Formulaire de recherche (AJAX)
    // Soumission du formulaire de recherche en AJAX.
    $(document).on('submit', '#search-form', function(e) { 
        e.preventDefault(); 

        $.ajax({ 
            url: $(this).attr('action'), 
            type: 'GET', 
            data: $(this).serialize(), 
            dataType: 'json', 
            success: function(response) { 
                $('#notification-message').text(response.message); 
                $('#notification-banner') 
                    .removeClass('success warning error info')
                    .addClass(response.statut || 'info') 
                    .fadeIn(); 
                $('#resultats').html(response.html).hide().fadeIn(); 
            },
            error: function() { 
                $('#notification-message').text('Une erreur est survenue lors de la recherche.'); 
                $('#notification-banner').fadeIn(); 
            }
        });
    });



    // Connexion AJAX
    // Connexion en AJAX et rafraîchissement du contenu.
    $(document).on('submit', '#login-form-ajax', function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                $('#notification-message').text(res.message);
                $('#notification-banner')
                    .removeClass('success warning error info')
                    .addClass(res.statut || 'info')
                    .fadeIn();
                if (res.pseudo) {
                    setUserBadge(res.pseudo);
                }
                // Si l'utilisateur venait de Proposer, on y retourne après login
                var redirectAfterLogin = window.lastNavUrl || 'index.php?r=site/compte&nav=1';
                $.get(redirectAfterLogin, function(html) {
                    var fragment = $(html).find('#page-content').first().html() || html;
                    if (fragment) {
                        $('#page-content').html(fragment);
                    }
                });
            }
        });
    });

    // Afficher/masquer le formulaire d'inscription
    // Bascule l'affichage du formulaire d'inscription.
    $(document).on('click', '#toggle-signup', function() {
        var panel = $('#signup-panel');
        panel.toggle();
    });

    // Inscription AJAX
    // Inscription en AJAX et rechargement de la zone compte.
    $(document).on('submit', '#signup-form-ajax', function(e) {
        e.preventDefault();
        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: $(this).serialize(),
            dataType: 'json',
            success: function(res) {
                $('#notification-message').text(res.message);
                $('#notification-banner')
                    .removeClass('success warning error info')
                    .addClass(res.statut || 'info')
                    .fadeIn();
                if (res.pseudo) {
                    setUserBadge(res.pseudo);
                }
                // Recharge le contenu du compte après création
                $.get('index.php?r=site/compte&nav=1', function(html) {
                    var fragment = $(html).find('#page-content').first().html() || html;
                    if (fragment) {
                        $('#page-content').html(fragment);
                    }
                });
            }
        });
    });

    // Déconnexion AJAX
    // Déconnexion en AJAX et mise à jour de l'interface.
    $(document).on('click', '#logout-btn', function() {
        $.ajax({
            url: 'index.php?r=site/logout-ajax',
            type: 'POST',
            dataType: 'json',
            success: function(res) {
                $('#notification-message').text(res.message);
                $('#notification-banner')
                    .removeClass('success warning error info')
                    .addClass(res.statut || 'info')
                    .fadeIn();
                setUserBadge(null);
                // Recharge le compte pour refléter la déconnexion
                $.get('index.php?r=site/compte&nav=1', function(html) {
                    var fragment = $(html).find('#page-content').first().html() || html;
                    if (fragment) {
                        $('#page-content').html(fragment);
                    }
                });
            }
        });
    });

    // Réservation AJAX depuis les résultats
    // Réserve un voyage depuis la liste des résultats.
    $(document).on('click', '.btn-reserver', function() {
        var voyageId = $(this).data('voyage-id');
        var nbPersonnes = $(this).data('nb-personnes');
        $.ajax({
            url: 'index.php?r=site/reserver-voyage',
            type: 'POST',
            dataType: 'json',
            data: {voyageId: voyageId, nbPersonnes: nbPersonnes},
            success: function(res) {
                $('#notification-message').text(res.message);
                $('#notification-banner')
                    .removeClass('success warning error info')
                    .addClass(res.statut || 'info')
                    .fadeIn();
            }
        });
    });

    // Proposer un voyage AJAX
    // Soumet la proposition de voyage en AJAX après vérification des champs.
    $(document).on('submit', '#proposer-form', function(e) {
        e.preventDefault();
        // Vérification simple côté client pour éviter un "rien ne se passe"
        var requiredFields = ['depart', 'arrivee', 'typeId', 'marqueId', 'tarif', 'nbPlace', 'nbBagage', 'heureDepart'];
        var missing = requiredFields.filter(function(name) {
            var val = $(e.currentTarget).find('[name="' + name + '"]').val();
            return !val || String(val).trim() === '';
        });
        if (missing.length > 0) {
            $('#notification-message').text('Merci de remplir tous les champs obligatoires.');
            $('#notification-banner')
                .removeClass('success warning error info')
                .addClass('warning')
                .fadeIn();
            return;
        }

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            dataType: 'json',
            data: $(this).serialize(),
            success: function(res) {
                $('#notification-message').text(res.message);
                $('#notification-banner')
                    .removeClass('success warning error info')
                    .addClass(res.statut || 'info')
                    .fadeIn();
            },
            error: function() {
                $('#notification-message').text('Erreur lors de la publication du voyage.');
                $('#notification-banner')
                    .removeClass('success warning error info')
                    .addClass('error')
                    .fadeIn();
            }
        });
    });
});
