<?php 
try { 
// a. Connexion à la base de données   
$base = new PDO('mysql:host=localhost; dbname=projet2','root','');
echo "connexion a la base de donnees reussie";
echo "<br>";

$Nom = $_POST['nom']; 
$Prenom = $_POST['prenom'];
$Grade = $_POST['grade'];
$MDP = $_POST['mdp'];


//Hashage du mdp
$pwd_hashed = password_hash($MDP,PASSWORD_DEFAULT);

$base->beginTransaction(); // Démarrer la transaction

//a. recuperer l'identifiant pour le grade

$sql = "SELECT IDgrade FROM grade WHERE  grade.nom_du_grade='$Grade'";
	$resultat=$base->query($sql);
	echo "<br>";
	echo "<br>";
	while($ligne=$resultat->fetch(PDO::FETCH_ASSOC))
		{
		$id=$ligne['IDgrade'];
		}

// b. Ajouter un nouvel employe
$requete= $base->prepare("INSERT INTO employe(IDemploye, Nom_e, Prenom_e,IDgrade, MDP_employe)
        VALUES(NULL, '$Nom', '$Prenom','$id','$pwd_hashed')");
$requete->execute();

// c. Récupérer l'ID de l'employe
$EmployeID = $base->lastInsertId(); 
echo "Id de l'employe : " . $EmployeID . "<br>";

// d. Valider la transaction 
$base->commit(); 
echo "Transaction validée avec succès !"; 
} 
// e. Annuler la transaction en cas d'erreur 
catch (Exception $e) { 
if (isset($base) && $base->inTransaction()) { 
$base->rollBack(); 
} 
die("<br>Erreur : " . $e->getMessage() 
. "<br>Transaction annulée (ROLLBACK)."); 
} 
?> 
