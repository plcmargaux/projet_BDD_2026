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
    $Id = $_POST['ID'] ?? '';
    $MDP_empl = $_POST['MDP_employe'] ?? '';
    // 3. requete dans la BDD des informations dans la table client
    $sql = "SELECT * FROM employe
            WHERE IDemploye = :Id";

    $requete = $base->prepare($sql);

    $requete->execute([
        'Id' => $Id
    ]);

    // 4. Récupération du résultat
    $employe = $requete->fetch(PDO::FETCH_ASSOC);
    $mdp=$employe['MDP_employe'];
    if(password_verify($MDP_empl,$mdp)){
        echo "Mot de passe valide";
        $emp=true;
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

<?php if ($emp) { ?>

    <h1>Bienvenue <?php echo htmlspecialchars($employe['Prenom_e']); ?>
        <?php echo htmlspecialchars($employe['Nom_e']); ?> 
    </h1>

    <p>Vous êtes connecté avec succès.</p>

    <h2>1. Afficher mes informations </h2>
            <pre>
            <form action = 'affichage_employe.php' method = 'post'>
                Mon identifiant : <input type = "hidden" name = 'idaff'
                value="<?php echo htmlspecialchars($employe['IDemploye']); ?>" >
                
                <input type = 'submit' value =  'Afficher'>
            </form>
    </pre>

    <!-- 2. MODIFIER SES INFOS -->

    <h2>2. Mettre à jour mes informations personnelles</h2>
    
    <form action="modif_employe.php" method="post">

        <input type="hidden" name="idmodif" value="<?php echo htmlspecialchars($employe['IDemploye']); ?>">
        
        <input type="submit" name="afficher" value="Mettre à jour">
    
    </form>

    <h2>3. Afficher mes commandes non terminees</h2>
            <form action = 'commande_act_employee.php' method = 'post'>
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($employe['IDemploye']); ?>"> 
                        <input type = 'submit' value = ' Afficher'>
            </form>



    <h2>4. Afficher mon historique des commandes</h2>
            <form action = 'histo_employe.php' method = 'post'>  
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($employe['IDemploye']); ?>">   
                <input type = 'submit' value = 'Afficher'>
            </form>

    <h2>5. Modifier le statut d'une commande</h2>
           <form action = 'status.php' method = 'post'>  
                Numero de la commande : <input type="text" name="commande">
                Numero du nouveau statut (1,2,3) : <input type="text" name="statut">
                <input type = 'submit' value = 'Modifier'>
            </form> 

    <h2>6. Mettre à jour le stock</h2>
            <form action ='stock.php' method ='post'>
                Identifiant du produit : <input type="text" name="prod">
                Nouvelle quantite : <input type="text" name="qte">
                <input type='submit' value="Mettre a jour">
            </form>

<?php } else { ?>

    <h2>Adresse mail ou mot de passe incorrect</h2>

    <a href="index.html">Retour à la page de connexion</a>

<?php } ?>

</body>

</html>