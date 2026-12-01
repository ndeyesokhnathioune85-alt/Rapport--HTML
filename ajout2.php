<!-- insertion.php -->

<?php

    require "connexion.php";
 if ($_SERVER ['REQUEST_METHOD']==='POST'){
    $prenom = $_POST["prenom"];
    $nom = $_POST["nom"];
    $telephone = $_POST["telephone"];
 
    $sql = "INSERT INTO professeur (prenom,nom , telephone)
            VALUES ('$prenom', '$nom', '$telephone')";
 
    if (mysqli_query($connexion, $sql)) {
        echo "professeur ajouté avec succès (id " . mysqli_insert_id($connexion) . ")";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
 }
?>
<form action="ajout2.php" method="post">
	
    <input type="text" name="prenom" placeholder="Prenom" required>
    <input type="text" name="nom" placeholder="Nom" required>
    <input type="number" name="telephone" placeholder="telephone">

    <button type="submit">Ajouter</button>
</form>
