<!-- insertion.php -->

<?php

    require "connexion.php";
 if ($_SERVER ['REQUEST_METHOD']==='POST'){
    $nom = $_POST["nom"];
    $duree = $_POST["duree"];
    $prof = $_POST["prof"];
 
    $sql = "INSERT INTO cours (nom,duree ,prof)
            VALUES ('$nom', '$duree', '$prof')";
 
    if (mysqli_query($connexion, $sql)) {
        echo "cours ajouté avec succès (id " . mysqli_insert_id($connexion) . ")";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
 }
?>
<form action="ajout3.php" method="post">
	
    <input type="text" name="nom" placeholder="nom" required>
    <input type="number" name="duree" placeholder="duree" required>
    <input type="text" name="prof" placeholder="prof">

    <button type="submit">Ajouter</button>
</form>ss