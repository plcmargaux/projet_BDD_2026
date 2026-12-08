
<?php

try {

    // 1. Connexion à la base de données
    $base = new PDO(
        'mysql:host=localhost;dbname=projet2;charset=utf8',
        'root',
        ''
    );

    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 2. Récupération des informations saisies
    $Email = $_POST['Email'] ?? '';
    $MDP_client = $_POST['MDP_client'] ?? '';

    // 3. requete dans la BDD des informations dans la table client
    $sql = "SELECT * FROM client
            WHERE E_mail = :Email";

    $requete = $base->prepare($sql);

    $requete->execute([
        ':Email' => $Email
    ]);



    // 4. Récupération du résultat
    $client = $requete->fetch(PDO::FETCH_ASSOC);
    $mdp=$client['MDP_client'];
    if(password_verify($MDP_client,$mdp)){
        echo "Mot de passe valide";
    }
    else{
        die("Mot de passe incorrect");
    }
    

}
catch (PDOException $e) {

    die("Erreur de connexion : " . $e->getMessage());

}

?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Identifiant et mot de passe client</title>
</head>

<body>

<?php if ($client) { ?>

    <h1>Bienvenue <?php echo htmlspecialchars($client['Prenom']); ?>
        <?php echo htmlspecialchars($client['Nom']); ?> 
    </h1>

    <p>Vous êtes connecté avec succès.</p>

    <h2>1. Afficher mes informations</h2>
    <form action="affichage_client.php" method="post">
    <input type="hidden" name="Email"
        value="<?php echo htmlspecialchars($client['E_mail']); ?>">
        
        <input type="submit" name="afficher" value="Ajouter">
    
    </form>


    <!-- 2. MODIFIER UN CLIENT -->

    <h2>2. Mettre à jour mes informations personnelles</h2>
    
    <form action="modifier.php" method="post">

        <input type="hidden" name="Email"
        value="<?php echo htmlspecialchars($client['E_mail']); ?>">
        
        <input type="submit" name="afficher" value="Mettre à jour">
    
    </form>


    <!-- 3. EFFECTUER UNE COMMANDE -->

    <h2>3. Effectuer une commande</h2>

    <form action="commande.php" method="post">
        <input type="hidden" name="Email"
        value="<?php echo htmlspecialchars($client['E_mail']); ?>">

        <input type="submit" value="Commandes">

    </form>

<?php } else { ?>

    <h2>Adresse mail ou mot de passe incorrect</h2>

    <a href="index.html">Retour à la page de connexion</a>

<?php } ?>

</body>

</html>
