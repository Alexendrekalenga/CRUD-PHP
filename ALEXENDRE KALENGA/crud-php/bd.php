<?php
try {
    // On se connecte à MySQL
    $db = new PDO("mysql:host=localhost;dbname=crud_app;charset=utf8", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(Exception $e) {
    // Si ça ne marche pas, afficher l'erreur
    die("Erreur : ".$e->getMessage());
}
?>