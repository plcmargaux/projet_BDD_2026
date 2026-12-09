<?php 
try { 
    $commande=$_POST['commande'];
    $statut=$_POST['statut'];
    if(isset($commande)){
    // a. Connexion à la base de données   
    $base = new PDO('mysql:host=localhost; dbname=projet2','root','');
    echo "connexion a la base de donnees reussie";
    echo "<br>";

    $base->beginTransaction();

    $sql="INSERT INTO lien_etat(N_commande,IDetat_commande,Date_heure) VALUES ($commande,$statut,CURDATE())";
    $requete=$base->prepare($sql);

    $requete->execute();

    $base->commit(); 
    echo "Changement de statut reussi";
    }
}

// f. Annuler la transaction en cas d'erreur 
catch (Exception $e) { 
if (isset($base) && $base->inTransaction()) { 
$base->rollBack(); 
} 
die("<br>Erreur : " . $e->getMessage() 
. "<br>Transaction annulée (ROLLBACK)."); 
} 
?> 