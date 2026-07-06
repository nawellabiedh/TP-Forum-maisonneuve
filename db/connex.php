<?php 
/**
 * connex.php - Connexion à la base de données
 * 
 * Ce fichier établit la connexion à la base de données MySQL
 * et configure l'encodage des caractères.
 */
$connex = mysqli_connect('127.0.0.1', 'root', '', 'forum_maisonneuve', 3307);

if (mysqli_connect_error()) {
    echo "Fail to connect " . mysqli_connect_error();
    exit;
}

mysqli_set_charset($connex, 'utf8');


?>