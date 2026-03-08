<?php
include("bd.php");

if(isset($_POST["ajouter"])){

    $nom = $_POST["nom"];
    $postnom = $_POST["postnom"];
    $age = $_POST["age"];

    $stmt = $db->prepare("INSERT INTO etudiant(nom, postnom, age) VALUES(:nom, :postnom, :age)");
    $stmt->execute([
        "nom"=>$nom,
        "postnom"=>$postnom,
        "age"=>$age
    ]);

    header("Location: index.php");
}
?>

<h2>Ajouter un étudiant</h2>

<form method="POST">

Nom : <br>
<input type="text" name="nom"><br><br>

Postnom : <br>
<input type="text" name="postnom"><br><br>

Age : <br>
<input type="number" name="age"><br><br>

<button type="submit" name="ajouter">Ajouter</button>

</form>