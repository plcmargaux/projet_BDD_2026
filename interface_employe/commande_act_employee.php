<?php
try{
	$base = new PDO('mysql:host=localhost;dbname=projet2','root','');
	echo "Connexion à la base de données réussite<br>";

	$id_empl=$_POST['id'];

	$sql = "SELECT commande.N_commande, commande.Date, commande.Commentaires, commande.E_mail, employe.Nom_e, employe.Prenom_e, produit.Nom_p FROM commande,en_charge, employe, produit, lien_etat,etat_de_commande 
	WHERE  employe.IDemploye=en_charge.IDemploye and employe.IDemploye='$id_empl' and commande.N_commande=en_charge.N_commande and commande.N_commande=lien_etat.N_commande and lien_etat.IDetat_commande=etat_de_commande.IDetat_commande and (etat_de_commande.etat='en cours' or etat_de_commande.etat='a traiter');";
	$resultat=$base->query($sql);
	echo "<br>";
	echo "<br>";
	$tab=$resultat->fetchAll();
	$count=sizeof($tab);
	
	if($count >=1){
		foreach($tab as $ligne)
			{
			$id=$ligne['N_commande'];
			$date=$ligne['Date'];
			$comm=$ligne['Commentaires'];
			$Email=$ligne['E_mail'];
			$Nom=$ligne['Nom_e'];
			$Prenom=$ligne['Prenom_e'];
			$prod=$ligne['Nom_p'];
			echo "$id ,date : $date, commentaire : $comm, Email client : $Email, Nom employé : $Nom Prénom employé : $Prenom, Produit : $prod";
			echo "<br>";
			}
		}
	else{
		echo "Il n'y a pas de commande non terminée.";
	}
   }
catch (Exception $e){
//message en cas d'erreur
die('Erreur : '.$e->getMessage());
}
?>