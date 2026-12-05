<?php

//session_start();
include_once(__DIR__ . '/../fonctions.inc.php');
include_once(__DIR__ . '/../config.php');
connect();
session_start();

// Action modifiant des donnees : jeton CSRF obligatoire.
csrf_check();

// Action reservee aux utilisateurs connectes.
require_login();

// Recuperation des variables POST
$inv_name = $_POST['inv_name'];
$statusout = $_POST['statusout'];

#update du status de l'invader
update_status($inv_name, $statusout);

# Pas de geojson en reponse : le client deplace lui-meme le marqueur.
$reponse = array('success' => true);

// pour le test : http://192.168.0.10:44/maj_click/maj_status.php?inv_name=PA_1238&statusout=OK
echo json_encode($reponse);
?>