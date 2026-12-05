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
$flash = $_POST['flash'];

#update du status de l'invader
if ($flash == 'vrai'){
	ajout_flash($inv_name);
} elseif ($flash == 'faux') {
	suppri_flash($inv_name);
}

# Pas de geojson en reponse : le client deplace lui-meme le marqueur.
$reponse = array('success' => true);

// pour le test : http://192.168.0.10:44/maj_click/maj_flash.php?inv_name=PA_1238$flash=vrai
echo json_encode($reponse);
?>