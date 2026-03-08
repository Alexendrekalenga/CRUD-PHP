<?php
include("bd.php"); // Connexion à la base
?>

<h1>Liste des étudiants</h1>
<a href="add.php">Ajouter un étudiant</a>

<table border="1" cellpadding="5">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Postnom</th>
            <th>Age</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $stmt = $db->prepare("SELECT * FROM etudiant");
        $stmt->execute();
        $etudiants = $stmt->fetchAll();

        foreach($etudiants as $etudiant){
        ?>
        <tr>
            <td><?php echo $etudiant["id"]; ?></td>
            <td><?php echo $etudiant["nom"]; ?></td>
            <td><?php echo $etudiant["postnom"]; ?></td>
            <td><?php echo $etudiant["age"]; ?></td>
            <td>
                <a href="modifier.php?id=<?php echo $etudiant['id']; ?>">Modifier</a> |
                <a href="supprimer.php?id=<?php echo $etudiant['id']; ?>">Supprimer</a>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>