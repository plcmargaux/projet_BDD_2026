<?php
try{
	$Email=$_POST['Email'];
	$base = new PDO('mysql:host=localhost;dbname=projet2','root','');
	echo "Connexion à la base de données réussite <br>";
	
	$sql = "SELECT Nom,Prenom,Rue,N_adre FROM client WHERE  E_mail='$Email';";
	$resultat=$base->query($sql);
	echo "<br>";
	echo "<br>";
	while($ligne=$resultat->fetch(PDO::FETCH_ASSOC))
		{
		$Nom=$ligne['Nom'];
		$Prenom=$ligne['Prenom'];
		$Rue=$ligne['Rue'];
		$Nadresse=$ligne['N_adre'];
		echo "$Email -Nom : $Nom, Prénom : $Prenom, Rue =$Rue,Numero d'adresse =$Nadresse";
		echo "<br>";
		}
   }
catch (Exception $e){
//message en cas d'erreur
die('Erreur : '.$e->getMessage());
}
?>