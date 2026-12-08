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

        if ($Nom_p === '') {

            echo "Veuillez renseigner le produit";

        } else {
            echo "Lancement de la commande";
            // Vérifier que le produit existe
            $sql = "SELECT Nom_p,Code_produit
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
                $sql3="INSERT INTO liste_articles(N_commande,Code_produit,Quantite) VALUES ($num,$prod,1);";
                $requete = $base->prepare($sql3);
                $requete->execute();
                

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
