<?php
try{
	$base = new PDO('mysql:host=localhost;dbname=projet2','root','');
	echo "Connexion à la base de données réussite<br>";

	$sql = "SELECT * FROM produit";
	$resultat=$base->query($sql);
	echo "<br>";
	echo "<br>";
	$tab=$resultat->fetchAll();
	$count=sizeof($tab);
	
	if($count >=1){
		foreach($tab as $ligne)
			{
			$id=$ligne['Code_produit'];
			$nomp=$ligne['Nom_p'];
			$prix=$ligne['Prix'];
			$stock=$ligne['Quantite_en_stock'];
			$cat=$ligne['IDcategorie'];
			echo "$id ,Nom produit : $nomp, Quantite en stock : $stock, Prix : $prix, categorie : $cat";
			echo "<br>";
			}
		}
	else{
		echo "Il n'y a pas de produits a afficher.";
	}
   }
catch (Exception $e){
//message en cas d'erreur
die('Erreur : '.$e->getMessage());
}
?>