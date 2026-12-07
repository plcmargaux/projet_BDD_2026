
<?php

try {

    // Connexion à la base de données
    $base = new PDO(
        'mysql:host=localhost;dbname=projet2;charset=utf8',
        'root',
        ''
    );

    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Récupération de l'identifiant
    $idmodif = $_POST['idmodif'] ?? '';

    // Vérification de l'existence du client
    $sql = "SELECT * FROM employe WHERE employe.IDemploye = :id";

    $requete = $base->prepare($sql);
    $requete->execute([':id' => $idmodif]);

    $empl = $requete->fetch(PDO::FETCH_ASSOC);

    if (!$empl) {
        die("Aucun employe ne correspond à cet identifiant.");
    }

    // Si le formulaire de modification a été soumis
    if ($_SERVER['REQUEST_METHOD'] === 'POST'
        && isset($_POST['modifier'])) {

        $champs = ['Nom_e', 'Prenom_e', 'IDgrade'];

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

            $sql = "UPDATE employe SET "
                 . implode(', ', $modifications)
                 . " WHERE IDemploye = :id";

            $parametres[':id'] = $id;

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

    <form action="modif_employe.php" method="post">

        <input type="hidden" name="Id"
               value="<?php echo htmlspecialchars($idmodif); ?>">

        Nom :
        <input type="text" name="Nom"
               value="<?php echo htmlspecialchars($empl['Nom_e']); ?>">
        <br><br>

        Prénom :
        <input type="text" name="Prenom"
               value="<?php echo htmlspecialchars($empl['Prenom_e']); ?>">
        <br><br>

        Identifiant du grade :
        <input type="text" name="Grade"
               value="<?php echo htmlspecialchars($empl['IDgrade']); ?>">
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