
<?php

try {

    // Connexion à la base de données
    $base = new PDO(
        'mysql:host=localhost;dbname=projet;charset=utf8',
        'root',
        ''
    );

    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupération de l'identifiant
    $Email = $_POST['Email'] ?? '';

    if ($Email === '' || !filter_var($Email, FILTER_VALIDATE_EMAIL)) {
    die("Adresse e-mail invalide.");
    }

    // Vérification de l'existence du client
    $sql = "SELECT * FROM client WHERE Email = :Email";

    $requete = $base->prepare($sql);
    $requete->execute([':Email' => $Email]);

    $client = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$client) {
        die("Aucun client ne correspond à cet identifiant.");
    }

    // Si le formulaire de modification a été soumis
    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && isset($_POST['modifier'])) {

        $champs = ['Nom', 'Prenom', 'Rue', 'N_adre', 'MDP_client', 'Code_postal', 'Email'];

        $modifications = [];
        $parametres = [];

        foreach ($champs as $champ) {

            if (isset($_POST[$champ]) && $_POST[$champ] !== '') {

                $modifications[] = "$champ = :$champ";
                $parametres[":$champ"] = $_POST[$champ];

            }
        }

        if (empty($modifications)) {

            echo "Veuillez remplir au moins un champ.";

        } else {

            $sql = "UPDATE client SET "
                 . implode(', ', $modifications)
                 . " WHERE Email = :Email";

            $parametres[':Email'] = $Email;

            $requete = $base->prepare($sql);
            $requete->execute($parametres);

            echo "<h3>Modification effectuée avec succès !</h3>";

        }
    }

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Modifier mes informations</title>
</head>

<body>

    <h1>Modifier mes informations personnelles</h1>

    <p>Identifiant client :
       <strong><?php echo htmlspecialchars($Email); ?></strong>
    </p>

    <form action="modifier.php" method="post">

        <input type="hidden" name="Email"
               value="<?php echo htmlspecialchars($Email); ?>">

        Nom :
        <input type="text" name="Nom"
               value="<?php echo htmlspecialchars($client['Nom']); ?>">
        <br><br>

        Prénom :
        <input type="text" name="Prenom"
               value="<?php echo htmlspecialchars($client['Prenom']); ?>">
        <br><br>

        Rue :
        <input type="text" name="Rue"
               value="<?php echo htmlspecialchars($client['Rue']); ?>">
        <br><br>
        
        Numéro :
        <input type="text" name="N_adre"
               value="<?php echo htmlspecialchars($client['N_adre']); ?>">
        <br><br>

        Mot de passe :
        <input type="text" name="MDP_client"
               value="<?php echo htmlspecialchars($client['MDP_client']); ?>">
        <br><br>

        Code postal :
        <input type="number" name="Code_postal"  ,
               value="<?php echo htmlspecialchars($client['Code_postal']); ?>">
        <br><br>

        <input type="submit" name="modifier" value="Enregistrer les modifications">

    </form>

</body>
</html>

<?php

}
catch (PDOException $e) {

    die("Erreur : " . $e->getMessage());

}

?>
