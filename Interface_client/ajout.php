
<?php

try {

    // Récupération des données du formulaire
    $Nom = $_POST['Nom'];
    $Prenom = $_POST['Prenom'];
    $Rue = $_POST['Rue'];
    $N_adre = $_POST['N_adre'];
    $MDP_client = $_POST['MDP_client'];
    $Code_postal = $_POST['Code_postal'];
    $Email = $_POST['Email'];

    //hachage du mdp
    $pwd_hashed = password_hash($MDP_client,PASSWORD_DEFAULT);

    // Connexion à la base de données
    $base = new PDO(
        'mysql:host=localhost;dbname=projet2;charset=utf8',
        'root',
        ''
    );

    $base->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Préparation de la requête SQL
    $sql = "INSERT INTO client
            (Nom, Prenom, Rue, N_adre, MDP_client, Code_postal, E_mail)
            VALUES (:Nom, :Prenom, :Rue, :N_adre, :MDP_client, :Code_postal, :Email)";

    $requete = $base->prepare($sql);

    // Exécution de la requête
    $requete->execute([
        ':Nom' => $Nom,
        ':Prenom' => $Prenom,
        ':Rue'=> $Rue,
        ':N_adre'=> $N_adre,
        ':MDP_client'=> $pwd_hashed,
        ':Code_postal'=> $Code_postal,
        ':Email' => $Email
    ]);

    // L'adresse e-mail sert d'identifiant au client
    $identifiantClient = $Email;

    // Affichage du résultat
    echo "<h1>Inscription réussie !</h1>";

    echo "Bienvenue " . htmlspecialchars($Prenom) . " "
         . htmlspecialchars($Nom) . "<br>";

    echo "Votre identifiant client est : <strong>"
         . htmlspecialchars($identifiantClient) . "</strong><br>";

    echo "Votre inscription a été enregistrée avec succès.";

}

catch (PDOException $e) {

    die("Erreur : " . $e->getMessage());

}

?>
