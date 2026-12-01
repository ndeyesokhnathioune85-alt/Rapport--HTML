<?php
    require "connexion.php";
	if ($_SERVER["REQUEST_METHOD"] ==="POST"){
    $id = $_POST["id"];
    $nouveauPrenom = $_POST["prenom"];
	
 
     $sql = "UPDATE professeur
            SET prenom = '$nouveauPrenom'
            WHERE id = '$id'";

    if (mysqli_query($connexion, $sql)) {
        echo "professeur modifie avec succès";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
	}
?>
<form action="modifier2.php" method="post">
      <input type="number" name="id" placeholder="id" required>

    <input type="text" name="prenom" placeholder="prenom">
	
    <button type="submit">Modiier</button>
</form>
