<?php
include("bd.php");

if(!isset($_GET['id'])){
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Récupérer l'étudiant
$stmt = $db->prepare("SELECT * FROM etudiant WHERE id=:id");
$stmt->execute(['id'=>$id]);
$etudiant = $stmt->fetch();

if(!$etudiant){
    echo "Étudiant introuvable !";
    exit;
}

// Si le formulaire est soumis
if(isset($_POST['update'])){
    $nom = $_POST['nom'];
    $postnom = $_POST['postnom'];
    $age = $_POST['age'];

    $stmt = $db->prepare("UPDATE etudiant SET nom=:nom, postnom=:postnom, age=:age WHERE id=:id");
    $stmt->execute([
        'nom'=>$nom,
        'postnom'=>$postnom,
        'age'=>$age,
        'id'=>$id
    ]);

    header("Location: index.php");
}
?>

<h2>Modifier étudiant</h2>

<form method="POST">
Nom : <br>
<input type="text" name="nom" value="<?php echo $etudiant['nom']; ?>"><br><br>

Postnom : <br>
<input type="text" name="postnom" value="<?php echo $etudiant['postnom']; ?>"><br><br>

Age : <br>
<input type="number" name="age" value="<?php echo $etudiant['age']; ?>"><br><br>

<button type="submit" name="update">Modifier</button>
</form>