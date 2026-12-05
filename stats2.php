<?php
session_start();
include_once(__DIR__ . '/config.php');
include_once("./fonctions.inc.php");

connect();

// Page personnelle ("Mes flashs") : réservée aux utilisateurs connectés.
// restore_session_from_cookie() reconnecte un utilisateur "se souvenir de moi".
restore_session_from_cookie();
if (empty($_SESSION['login_user'])) {
    header('Location: adherent.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes statistiques - Invader Mapper</title>

    
    <!-- Inclure Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Pour gerer les dates dans les charts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.1/moment.min.js"></script>
    <!-- Inclure l'adaptateur pour Moment.js -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-adapter-moment"></script>


    <!-- Inclure jQuery et DataTables -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
    <link href="https://cdn.datatables.net/1.10.21/css/jquery.dataTables.min.css" rel="stylesheet">
    <!-- Inclure les styles CSS pour les boutons DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css">
    <!-- Inclure les scripts JS pour les boutons DataTables et les fonctionnalités d'exportation -->
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
    <!-- Inclure les fichiers CSS pour DataTables Responsive -->
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.dataTables.min.css">
    <!-- Inclure les fichiers JS pour DataTables et DataTables Responsive -->
    <script src="https://cdn.datatables.net/responsive/2.2.3/js/dataTables.responsive.min.js"></script>

    <!-- Inclure Materialize CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css" rel="stylesheet">
    <!-- Compiled and minified JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>

    <style>
        /* Thème sombre */
        body {
            background-color: #181c1f; /* Gris bleu très foncé */
            color: #e0e0e0; /* Gris clair */
        }

        table.dataTable {
            color: #e0e0e0; /* Gris clair pour le texte du tableau */
        }
        /* Personnaliser le graphique */
        .chart-container {
            color: #e0e0e0;
        }

        /* Personnaliser DataTables */
        .light-container {
            background-color: #2b2b36; /* Couleur de fond plus claire pour le conteneur */
            padding: 15px; /* Espace intérieur pour créer de l'espace autour de la table */
            border-radius: 4px; /* Coins arrondis pour le conteneur */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Ombre douce pour un effet de profondeur */
            margin: 20px 0; /* Marges verticales pour l'espace autour du conteneur */
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            color: #e0e0e0; /* Gris clair pour les éléments de formulaire */
            background-color: #323232; /* Gris moyen pour les champs de saisie et de sélection */
            border: none;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #e0e0e0 !important; /* Gris clair pour la pagination */
            background-color: transparent !important;
        }
        .dataTables_wrapper .dataTables_info {
            color: #e0e0e0 !important; /* Gris clair pour la pagination */
            background-color: transparent !important;
        }
        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            color: #323232 !important; /* Gris clair pour le bouton de page actuel */
            background-color: #424242 !important; /* Gris foncé pour le bouton de page actuel */
            border: none !important;
        }
        .dataTables_wrapper .dataTables_filter input {
            background-color: #19191e;
        }

        /* Materialize cache les <select> non initialisés : on garde celui de DataTables natif. */
        .dataTables_wrapper .dataTables_length select {
            display: inline-block;
            width: auto;
            height: 30px;
            padding: 0 24px 0 8px;
            border: 1px solid rgba(255, 255, 255, .2);
        }
        table.dataTable.dtr-inline.collapsed > tbody > tr[role="row"] > td:first-child:before,
        table.dataTable.dtr-inline.collapsed > tbody > tr[role="row"] > th:first-child:before {
            background-color: #e0e0e0; /* Grey background */
            color: #333; /* Darker text color for visibility */
            border: 1px solid #333; /* Darker border color for visibility */
        }
        .dataTables_wrapper .dt-buttons {
            margin-bottom: 8px;
        }
        .dataTables_wrapper .dt-button.btn-export {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 34px;
            padding: 0 12px;
            color: #181c1f;
            background-color: #ffa518;
            background-image: none;
            border: none;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            box-shadow: none;
        }
        .dataTables_wrapper .dt-button.btn-export:hover,
        .dataTables_wrapper .dt-button.btn-export:active {
            color: #181c1f;
            background-color: #ffb84d;
            background-image: none;
            box-shadow: none;
        }

        /* Pagination : le "…" de DataTables est en #333, invisible sur fond sombre */
        .dataTables_wrapper .dataTables_paginate .ellipsis {
            color: #e0e0e0 !important;
        }

        /* Actions en icône (poubelle) */
        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            padding: 0;
            border: 1px solid rgba(255, 165, 24, .35);
            border-radius: 4px;
            background: transparent;
            color: #ffa518;
            cursor: pointer;
            vertical-align: middle;
            transition: background-color .15s, border-color .15s;
        }
        .btn-icon:hover { background-color: rgba(255, 165, 24, .12); }
        .btn-icon--danger {
            color: #ff7a5c;
            border-color: rgba(255, 122, 92, .35);
        }
        .btn-icon--danger:hover { background-color: rgba(255, 122, 92, .12); }

        .btn-small.btn-small--danger {
            color: #ff7a5c;
            border-color: rgba(255, 122, 92, .45);
        }
        .btn-small.btn-small--danger:hover { background-color: rgba(255, 122, 92, .12); }
        table.striped>tbody>tr:nth-child(odd) { background-color: #24242e; } /* Nuance pour les lignes impaires */
        table.striped>tbody>tr:nth-child(even) { background-color: #19191e; } /* Nuance pour les lignes paires */

        /* Boutons : accent orange du site au lieu du turquoise Materialize */
        .btn { background-color: #ffa518; color: #181c1f; }
        .btn:hover, .btn:focus { background-color: #ffb84d; }
        .btn-small, .btn.btn-dark {
            background-color: #22323d;
            color: #ffa518;
            border: 1px solid rgba(255, 165, 24, .45);
            box-shadow: none;
        }
        .btn-small:hover, .btn.btn-dark:hover { background-color: #2a3d4a; }

        /* Images des invaders et photos (auparavant répétées dans chaque include) */
        .inv-thumb {
            width: 25px;
            height: 25px;
            object-fit: cover;
            background: #2a2a2a;
            vertical-align: middle;
        }
        .photo-thumb {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 3px;
            background: #2a2a2a;
        }
        .photo-status {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.8em;
            white-space: nowrap;
        }
        .photo-status.accepted { background-color: #1b5e20; color: #fff; }
        .photo-status.pending { background-color: #e65100; color: #fff; }
        .action-buttons { display: flex; gap: 5px; }

        #userFalshtable td:last-child { white-space: nowrap; }

        .modal {
            background: linear-gradient(to right, #3a6a8aee, #65666aee); /* Exemple de dégradé bleu */
            color: #ffffff; /* Couleur du texte */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Ombre légère */
            border-radius: 4px; /* Coins arrondis */
            font-size: 1em; /* Taille de la police plus grande */
        }
        .modal textarea {
            color: #fff;
        }
        
        h3{
          font-family: 'Tiny5', Arial, sans-serif;
        }
        
        .stat-value{
        font-family: 'Tiny5', Arial, sans-serif;
        }

    </style>
</head>
<body>
<?php include_once("./navbar.php"); ?>


<div class="container">
    <!-- Statistiques -->
    <h3>Overview</h3>
    <?php include_once("./graphs/overview_user.php"); ?>

    <!-- Graphique historique -->
    <h3>Mon historique de flashs</h3>
    <div class="row">
        <div class="col s12">
            <canvas id="historyChart" style="min-height:350px;"></canvas>
            <?php include_once("./graphs/graph_historique2.php"); ?>
        </div>
    </div>


    <!-- Modal Structure pour ajouter des flash avec une liste -->
    <div id="myModal" class="modal">
        <div class="modal-content">
            <h4>Ajouter les noms des invaders flashés</h4>
            <p style="font-size:small;">
                Insérer les noms des invaders au format 'PA_2,PA_34,FTBL_12,etc'. En majuscule, séparés par des vigules.
            </p>
            <div class="input-field">
                <textarea id="malisteaajouter" class="materialize-textarea"></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <img id="loading" src="./img/spinner.gif" alt="Updating ..." style="display: none;" />
            <a href="#!" class="modal-close waves-effect waves-green btn-flat">Close</a>
            <a href="#!" class="waves-effect waves-green btn" onclick="ajout_flash_depuis_liste()">Ajouter</a>
        </div>
    </div>

    <!-- Tableau -->
    <h3>Mes flashs</h3>
    <div class="light-container">
        <div class="row">
            <div class="col s12">
                <?php include_once("./graphs/tableau_flash2.php"); ?> <!-- date id  = userFalshtable -->
            </div>
        </div>
        <button data-target="myModal" class="btn modal-trigger">Ajouter des flashs</button>
    </div>

    <!-- Tableau -->
    <h3>Mes modifications</h3>
    <div class="light-container">
        <div class="row">
            <div class="col s12">
                <?php include_once("./graphs/tableau_etat_user2.php"); ?>
            </div>
        </div>
    </div>

    <h3>Mes contributions</h3>
    <div class="light-container">
        <div class="row">
            <div class="col s12">
                <?php include_once("./graphs/tableau_mes_ajouts2.php"); ?>
            </div>
        </div>
    </div>

    <h3>Mes photos</h3>
    <div class="light-container">
        <div class="row">
            <div class="col s12">
                <?php include_once("./graphs/tableau_mes_photos2.php"); ?>
            </div>
        </div>
    </div>



</div>


<script>

    // Les 4 tableaux sont chargés à la demande par stats_data.php.
    // Chaque cellule est déjà rendue en HTML par le serveur.
    var userFlashTable, tableetat, tablepositionuser, tablemesphotos;

    var statsTables = {
        flash:     { cols: 7, sortable: [0, 2, 3, 4, 5],       order: [[4, 'desc']], export: true },
        etat:      { cols: 6, sortable: [0, 2, 3, 4],          order: [[0, 'asc']],  export: false },
        positions: { cols: 8, sortable: [0, 2, 3, 4, 5, 6],    order: [[0, 'asc']],  export: true },
        photos:    { cols: 8, sortable: [0, 2, 3, 4, 5, 6, 7], order: [[4, 'desc']], export: true }
    };

    function initStatsTable(selector, table) {
        var cfg = statsTables[table];
        var columns = [];
        for (var i = 0; i < cfg.cols; i++) {
            columns.push({ data: i, orderable: cfg.sortable.indexOf(i) !== -1 });
        }

        var options = {
            serverSide: true,
            processing: true,
            responsive: true,
            autoWidth: false,
            pageLength: 25,
            lengthMenu: [10, 25, 50, 100],
            order: cfg.order,
            ajax: { url: 'stats_data.php', data: { table: table } },
            columns: columns,
            language: {
                processing: 'Chargement…',
                search: 'Rechercher :',
                lengthMenu: 'Afficher _MENU_ lignes',
                info: '_START_ à _END_ sur _TOTAL_ entrées',
                infoFiltered: '(_MAX_ entrées au total)',
                infoEmpty: 'Aucune entrée',
                zeroRecords: 'Aucun résultat',
                emptyTable: 'Aucune donnée',
                paginate: { previous: 'Préc.', next: 'Suiv.' }
            },
            dom: cfg.export ? 'Blfrtip' : 'lfrtip'
        };

        if (cfg.export) {
            options.buttons = [{
                text: '<i class="fa fa-download" aria-hidden="true"></i> Exporter en CSV',
                className: 'btn-export',
                action: function (e, dt) {
                    var order = dt.order()[0] || [0, 'asc'];
                    location.href = 'stats_data.php?table=' + table + '&export=1'
                        + '&q=' + encodeURIComponent(dt.search())
                        + '&order=' + order[0] + '&dir=' + order[1];
                }
            }];
        }

        return $(selector).DataTable(options);
    }

    $(document).ready(function() {
        userFlashTable = initStatsTable('#userFalshtable', 'flash');
        tableetat = initStatsTable('#tableetat', 'etat');
        tablepositionuser = initStatsTable('#tablepositionuser', 'positions');
        tablemesphotos = initStatsTable('#tablemesphotos', 'photos');
        $('.modal').modal();
    });

</script>



<script type="text/javascript">
    /*pour supprimer un flash du tableau des flash*/
    function click_to_NON_flash(inv_name) {
        if (!confirm('Supprimer le flash ' + inv_name + ' ?')) return;
        var dataString = 'inv_name=' + inv_name + '&flash=faux';
        $.ajax({
            type: "POST",
            url: "maj_click/maj_flash.php",
            data: dataString,
            cache: false,
            success: function (reponse) {
                var buttonCell = userFlashTable.cell($('#del_flash_' + inv_name).closest('td'));
                buttonCell.data("<button type='button' id='del_flash_" + inv_name + "' class='btn-icon' title='Remettre le flash' aria-label='Remettre le flash' onclick='cancel_click_to_NON_flash(\"" + inv_name + "\")'><i class='fa fa-undo' aria-hidden='true'></i></button>").draw();
            },
            error: action_error
        });
    }

    function cancel_click_to_NON_flash(inv_name) {
        click_to_flash(inv_name);
        var buttonCell = userFlashTable.cell($('#del_flash_' + inv_name).closest('td'));
        buttonCell.data("<button type='button' id='del_flash_" + inv_name + "' class='btn-icon btn-icon--danger' title='Supprimer le flash' aria-label='Supprimer le flash' onclick='click_to_NON_flash(\"" + inv_name + "\")'><i class='fa fa-trash' aria-hidden='true'></i></button>").draw();
    }

    function action_error() {
        alert('Action impossible. Recharge la page et réessaie.');
    }

    function click_to_detruit(inv_name) {
        if (!confirm('Marquer ' + inv_name + ' comme détruit ?')) return;
        var dataString = 'inv_name=' + inv_name + '&statusout=detruit';
        $.ajax({
            type: "POST",
            url: "maj_click/maj_status.php",
            data: dataString,
            cache: false,
            success: function (reponse) {
                // Recharge seulement le tableau, pas toute la page.
                tableetat.ajax.reload(null, false);
           },
           error: action_error
        });
    }

    function click_to_reactive(inv_name) {
        var dataString = 'inv_name=' + inv_name + '&statusout=OK';
        $.ajax({
            type: "POST",
            url: "maj_click/maj_status.php",
            data: dataString,
            cache: false,
            success: function (reponse) {
                // Recharge seulement le tableau, pas toute la page.
                tableetat.ajax.reload(null, false);
           },
           error: action_error
        });
    }

    function click_to_flash(inv_name) {
    var dataString = 'inv_name=' + inv_name + '&flash=vrai';
    $.ajax({
        type: "POST",
        url: "maj_click/maj_flash.php",
        data: dataString,
        cache: false,
        success: function (reponse) {
            //netoyage puis reapplication
       },
       error: action_error
    });
    }

    function click_to_flash_multi(list_inv_name) {
        var dataString = 'inv_names=' + list_inv_name ;
        $.ajax({
            url: 'maj_click/ajout_flash_multi.php',
            method: 'POST',
            data: dataString,
            cache: false,
            success: function (reponse) {
                    reponse = JSON.parse(reponse);
                    var insertedCount = reponse.insertedCount;
                    if (insertedCount > 0) {
                        alert(insertedCount + " invader(s) inséré(s) avec succès");
                        location.reload();
                    } else {
                        alert("Aucun invader inséré.");
                    }
            },
            error: function (xhr, status, error) {
                console.log("Erreur AJAX :", error);
                // Vous pouvez gérer l'erreur ici (par exemple, afficher un message d'erreur à l'utilisateur)
            },
            complete: function (xhr, status) {
                console.log("Requête AJAX terminée avec statut :", status);
                // Code à exécuter une fois la requête AJAX terminée (qu'elle ait réussi ou échoué)
            }
        });
    }



    /*Envoyer les listes vers le serveur*/
    function ajout_flash_depuis_liste(){ 
        $("#loading").show();
         /*recup et netoyage de l input :*/
         console.log(document.getElementById('malisteaajouter').value);
         txt_liste_inv = document.getElementById('malisteaajouter').value.replaceAll(/ /g, "");
         txt_liste_inv = txt_liste_inv.replaceAll("<div>", ",");
         txt_liste_inv = txt_liste_inv.replaceAll("</div>", "");
         txt_liste_inv = txt_liste_inv.replaceAll("<br>", "");
         txt_liste_inv = txt_liste_inv.replaceAll(";", ",");
         txt_liste_inv = txt_liste_inv.replaceAll("/", ",");
         txt_liste_inv = txt_liste_inv.replaceAll("\t", ",");
         txt_liste_inv = txt_liste_inv.replaceAll("-", ",");
         txt_liste_inv = txt_liste_inv.replaceAll(",,", ",");
         txt_liste_inv = txt_liste_inv.replaceAll("_0", "_");
         txt_liste_inv = txt_liste_inv.replaceAll("_0", "_");
         txt_liste_inv = txt_liste_inv.replaceAll("_0", "_");
         console.log(txt_liste_inv);

         //envoie d'une page entiere d'elements vers la base, qui se debrouille ensuite pour couper et crer la table
         click_to_flash_multi(txt_liste_inv);
    }


function delete_position_invader_base(inv_name) {
    if (!confirm('Retirer la contribution ' + inv_name + ' de la carte ?')) return;
    var dataString = 'inv_name=' + inv_name;
    $.ajax({
        type: "POST",
        url: "maj_click/delete_position.php",
        data: dataString,
        cache: false,
        success: function (reponse) {
            //on relance la page entière
           location.reload();
       },
       error: action_error
    });
}

    </script>



</body>
<?php include_once('footer.php'); ?>

</html>