 <?php
    require "connexion.php";
	if ($_SERVER["REQUEST_METHOD"] ==="POST"){
    $id = $_POST["id"];
    $nouveauPrenom = $_POST["prenom"];
	
 
     $sql = "UPDATE etudiant
            SET prenom = '$nouveauPrenom'
            WHERE id = '$id'";

    if (mysqli_query($connexion, $sql)) {
        echo "etudiant modifie avec succès";
    } else {
        echo "Erreur : " . mysqli_error($connexion);
    }
	}
?>
<form action="modifier.php" method="post">
      <input type="number" name="id" placeholder="id" required>

    <input type="text" name="prenom" placeholder="prenom">
	
    <button type="submit">Modiier</button>
</form>
