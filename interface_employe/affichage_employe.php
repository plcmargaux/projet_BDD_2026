<?php
try{
	$id=$_POST['idaff'];
	$base = new PDO('mysql:host=localhost;dbname=projet2','root','');
	echo "Connexion à la base de données réussite <br>";
	
	$sql = "SELECT IDemploye,Nom_e, Prenom_e, Nom_du_grade FROM employe, grade WHERE  employe.IDgrade=grade.IDgrade AND employe.IDemploye='$id'";
	$resultat=$base->query($sql);
	echo "<br>";
	echo "<br>";
	while($ligne=$resultat->fetch(PDO::FETCH_ASSOC))
		{
		$id=$ligne['IDemploye'];
		$Nom=$ligne['Nom_e'];
		$Prenom=$ligne['Prenom_e'];
		$Grade=$ligne['Nom_du_grade'];
		echo "$id -Nom : $Nom, Prénom : $Prenom, Grade : $Grade";
		echo "<br>";
		}
   }
catch (Exception $e){
//message en cas d'erreur
die('Erreur : '.$e->getMessage());
}
?>