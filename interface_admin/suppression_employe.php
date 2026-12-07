<?php 
try { 
    $supp=$_POST['idsupp'];

    if(isset($supp)){
    // a. Connexion à la base de données   
    $base = new PDO('mysql:host=localhost; dbname=projet2','root','');
    echo "Connexion a la base de donnees reussie";
    echo "<br>";

    $base->beginTransaction(); // Démarrer la transaction 

    // b. Supprimer un employe (si il existe)


    $sql = "DELETE from employe where IDemploye='$supp'";
	$requete=$base->prepare($sql);
    $requete->execute();


    // c. Valider la transaction 
    $base->commit(); 
    echo "Transaction validée avec succès !"; 
    echo "<br> L'employé ".$supp." est supprimé";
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