<?php
    // supprimer_traitement.php
    require "connexion.php";
	if(isset($_POST["id"])){
 
    $id = $_POST["id"];
 
    $sql = "DELETE FROM professeur WHERE id = '$id'";
 
    if (mysqli_query($connexion, $sql)) {
       echo "suppression reussie";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
	}

?>
<form action="supprimer2.php" method="post">
	
    <input type="number" name="id" placeholder="id" required>
    
    <button type="submit">supprimer</button>
</form>