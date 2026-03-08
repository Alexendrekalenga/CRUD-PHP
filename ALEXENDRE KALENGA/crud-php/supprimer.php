<?php
include("bd.php");

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Supprimer l'étudiant
$stmt = $db->prepare("DELETE FROM etudiant WHERE id=:id");
$stmt->execute(['id'=>$id]);

header("Location: index.php");
?>