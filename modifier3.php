<?php
    require "connexion.php";
	if ($_SERVER["REQUEST_METHOD"] ==="POST"){
    $id = $_POST["id"];
    $nouveauNom = $_POST["nom"];
	
 
     $sql = "UPDATE cours
            SET nom = '$nouveauNom'
            WHERE id = '$id'";

    if (mysqli_query($connexion, $sql)) {
        echo "cours modifie avec succès";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
	}
?>
<form action="modifier3.php" method="post">
      <input type="number" name="id" placeholder="id" required>

    <input type="text" name="nom" placeholder="nom">
	
    <button type="submit">Modiier</button>
</form>
