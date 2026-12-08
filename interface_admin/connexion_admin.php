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
    $MDP_admin = $_POST['MDP_employe'] ?? '';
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
    if(password_verify($MDP_admin,$mdp)){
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
        <?php echo htmlspecialchars($employe['Nom_e']); ?> !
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

    <!-- 2. MODIFIER UN CLIENT -->

    <h2>2. Mettre à jour mes informations personnelles</h2>
    
    <form action="modif_employe.php" method="post">

        <input type="hidden" name="idmodif"
        value="<?php echo htmlspecialchars($employe['IDemploye']); ?>">
        
        <input type="submit" name="afficher" value="Mettre à jour">
    
    </form>


    <!-- 3. AJOUTER UN EMPLOYE -->

    <h2>3. Ajouter un employe</h2>

    <form action='ajout_employe.php' method='post'>
                Nom : <input type='text' name='nom'> <br>
                Prenom : <input type='text' name='prenom'> <br>
                Grade : <input type='text' name='grade'> <br>
                Mot de passe : <input type='text' name='mdp'> <br>

                <input type='submit' value='ajouter'>
    </form>

    <!-- 4. supprimmer un employe -->

    <h2>4. Supprimer un employe</h2>
            <form action = 'suppression_employe.php' method = 'post'>
                ID de l'employe supprimer  : <input type = 'text' name = 'idsupp'>
                <input type = 'submit' value = 'Supprimer'>                                               
        </form>

    
    <h2>5. placer un client sur liste noire</h2>
            <form action = 'liste_noire.php' method = 'post'>
                E-mail du client a placer su liste noire: <input type = 'text' name = 'email'>
                
                <input type = 'submit' value = 'Mettre à jour'>                                                     
            </form>
    

    <h2>6. Afficher les commandes non terminees</h2>
            <form action = 'commande_act.php' method = 'post'>
                        <input type = 'submit' value = ' Afficher'>
            </form>



    <h2>7. Afficher l'historique des commandes</h2>
            <form action = 'histo.php' method = 'post'>     
                <input type = 'submit' value = 'Afficher'>
            </form>

    <h2>8. Afficher la liste des produits</h2>
            <form action ='prod.php' metho='post'>
                <input type='submit' value='Afficher'>
            </form>


<?php } else { ?>

    <h2>Adresse mail ou mot de passe incorrect</h2>

    <a href="index.html">Retour à la page de connexion</a>

<?php } ?>

</body>

</html>

