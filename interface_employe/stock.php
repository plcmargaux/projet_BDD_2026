<?php 
try { 
    $produit=$_POST['prod'];
    $qte=$_POST['qte'];
    echo "coucou";
    if(isset($produit)){
    // a. Connexion à la base de données   
    $base = new PDO('mysql:host=localhost; dbname=projet2','root','');
    echo "connexion a la base de donnees reussie";
    echo "<br>";

    $base->beginTransaction();

    $sql="UPDATE produit SET Quantite_en_stock= '$qte' WHERE produit.Code_produit='$produit'";
    $requete=$base->prepare($sql);

    $requete->execute();

    $base->commit(); 
    echo "Mise a jour des stocks reussie";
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