<?php 
try { 
    $email=$_POST['email'];
    if(isset($email)){
    // a. Connexion à la base de données   
    $base = new PDO('mysql:host=localhost; dbname=projet2','root','');
    echo "connexion a la base de donnees reussie";
    echo "<br>";

    $base->beginTransaction(); // Démarrer la transaction 

    $sql="UPDATE client SET client.Liste_noire=1 WHERE client.E_mail='$email'";
    $requete=$base->prepare($sql);

    $requete->execute();


    // c. Valider la transaction 
    $base->commit(); 
    echo "Transaction validée avec succès !"; 
    echo "<br> Le client ".$email." a été placé sur liste noire";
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