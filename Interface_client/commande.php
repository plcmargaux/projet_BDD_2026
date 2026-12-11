<?php
try {

    // Connexion à la base de données
    $base = new PDO(
        'mysql:host=localhost;dbname=projet2;charset=utf8',
        'root',
        ''
    );

    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);


    // Récupération de l'adresse e-mail
    $Email = $_POST['Email'] ?? '';

    if ($Email === '' || !filter_var($Email, FILTER_VALIDATE_EMAIL)) {
        die("Adresse e-mail invalide.");
    }


    // Vérification de l'existence du client
    $sql = "SELECT * FROM client WHERE E_mail = :Email";

    $requete = $base->prepare($sql);

    $requete->execute([
        ':Email' => $Email
    ]);

    $client = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$client) {
        die("Aucun client ne correspond à cette adresse e-mail.");
    }
    if($client['liste_noire']==1){  die("Vous ne pouvez pas effectuer de commande"); }


    // 4. Récupération de la liste des produits
    $sql = "SELECT Code_produit, Nom_p, Prix
            FROM produit
            ORDER BY Nom_p";

    $requete = $base->prepare($sql);

    $requete->execute();

    $produits = $requete->fetchAll(PDO::FETCH_ASSOC);


    // 5. Traitement du formulaire de commande
    if (isset($_POST['valider_commande'])) {

        $Nom_p = trim($_POST['Nom_p'] ?? '');
        $Commentaire = trim($_POST['Commentaires'] ?? '');
        $quantite=trim($_POST['Quantite']);

        if ($Nom_p === '') {

            echo "Veuillez renseigner le produit";

        } else {
            echo "Lancement de la commande";
            // Vérifier que le produit existe
            $sql = "SELECT Nom_p,Code_produit,Quantite_en_stock
                    FROM Produit
                    WHERE Nom_p = :Nom_p";

            $requete = $base->prepare($sql);

            $requete->execute([
                ':Nom_p' => $Nom_p
            ]);

            $produit = $requete->fetch(PDO::FETCH_ASSOC);

            if (!$produit) {

                echo "Le produit indiqué n'existe pas.";

            } else {
                if($produit['Quantite_en_stock']>=$quantite){

                // Construire le commentaire de la commande

                // La commande
                $sql = "INSERT INTO commande
                        (Date, Commentaires, E_mail)
                        VALUES (CURDATE(), '$Commentaire', '$Email');";

                $requete = $base->prepare($sql);

                $requete->execute();


                echo "<h2>Commande enregistrée avec succès !</h2>";

                $num=$base->lastInsertId();
                echo "Numéro de commande : ". $num;

                $sql2="INSERT INTO lien_etat(N_commande,IDetat_commande,Date_heure) 
                        VALUES ($num,1,CURDATE())";
                $requete = $base->prepare($sql2);
                $requete->execute();

                $prod=$produit['Code_produit'];
                $sql3="INSERT INTO liste_articles(N_commande,Code_produit,Quantite) VALUES ($num,$prod,$quantite);";
                $requete = $base->prepare($sql3);
                $requete->execute();
                

                //assignation a un employe
                $sql="SELECT IDemploye FROM employe WHERE IDgrade=2";
                $resultat=$base->query($sql);
                echo "<br>";
                echo "<br>";
                $tab=$resultat->fetchAll();
                $count=sizeof($tab);
                $candidats=[];
                
                if($count >=1){
                    foreach($tab as $ligne)
                        {
                        $id=$ligne['IDemploye'];
                        $candidats[]=$id;
                        }
                    }
                else{
                    echo "Il n'y a pas d'employe disponible";
                }

                $random=array_rand($candidats);
                $assigne = $candidats[$random];
                $sql3="INSERT INTO en_charge(N_commande,IDemploye) VALUES ($num,$assigne);";
                $requete = $base->prepare($sql3);
                $requete->execute();

                $nouv_qte=$produit['Quantite_en_stock']-$quantite;
                $sql="UPDATE produit SET Quantite_en_stock = $nouv_qte";
                $requete = $base->prepare($sql);
                $requete->execute();

                }
                else{ echo "La quantite du produit demandé est trop grande";}
            }
        }
    }

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des produits</title>
</head>

<body>

    <h1>Bienvenue dans notre espace de commande</h1>

    <p>
        Client :
        <strong><?php echo htmlspecialchars($client['Prenom'] . " " . $client['Nom']); ?></strong>
    </p>

    <h2>Liste des produits disponibles</h2>

    <table border="1" cellpadding="8">

        <tr>
            <th>Code produit</th>
            <th>Nom du produit</th>
            <th>Prix (€)</th>
        </tr>

        <?php foreach ($produits as $produit) { ?>

            <tr>
                <td>
                    <?php echo htmlspecialchars($produit['Code_produit']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($produit['Nom_p']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($produit['Prix']); ?>
                </td>
            </tr>

        <?php } ?>

    </table>


    <h2>Effectuer une commande</h2>

    <form action='commande.php' method="post">

        <input type="hidden" name="Email"
               value="<?php echo htmlspecialchars($Email); ?>">

        <label for="Nom_p">Nom du produit :</label>

        <input type="text" id="Nom_p" name="Nom_p" required>

        <br><br>

        <label for="Quantite">Quantite :</label>

        <input type="text" id="Quantite" name="Quantite" required>

        <br><br>

        <label for="Commentaire">Commentaire :</label>

        <textarea id="Commentaire" name="Commentaire"
                  rows="4" cols="40" required></textarea>

        <br><br>

        <input type="submit" name="valider_commande"
               value="Valider ma commande">

    </form>

</body>
</html>

<?php

}
catch (PDOException $e) {

    die("Erreur : " . $e->getMessage());

}

?>
