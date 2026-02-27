<?php
include 'functions.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des champs du formulaire
    $nom  = $_POST['nom'] ?? '';
    $email = $_POST['email'] ?? '';
    $mdp  = $_POST['mdp'] ?? '';
    $mdp2 = $_POST['mdp2'] ?? '';

    // Vérification des mots de passe
    if ($mdp !== $mdp2) {
        $message = "Les mots de passe ne correspondent pas.";
    } else {

        // Hash du mot de passe
        $mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

        // Requête d'insertion
        $sql = "INSERT INTO utilisateurs (nom, email, password) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);

        try {
            $stmt->execute([$nom, $email, $mdp_hash]);
            $message = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
        } catch (PDOException $e) {
            $message = "Erreur : " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Mobile Shopee</title>

    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
   
    <link rel="stylesheet" href="style.css">
</head>
<body>
   <section class="signup">
        <div class="left">
            <h1><span>I</span>nscription</h1>
            <img src="../img/inscription .jpeg" alt="">
        </div>

        <div class="right">
            <form action="">
                <div class="formItem">
                    <label for="nom">Nom</label><br>
                    <input type="text" id="nom" name="nom" placeholder="Nom">
                </div>

                <div class="formItem">
                    <label for="prenom">Prénom</label><br>
                    <input type="text" id="prenom" name="prenom" placeholder="Prénom">
                </div>

                <div class="formItem">
                    <label for="email">Adresse mail</label><br>
                    <input type="email" id="email" name="email" placeholder="Adresse mail">
                </div>

                <div class="formItem">
                    <label for="password">Mot de passe</label><br>
                    <input type="password" id="password" name="password" placeholder="Mot de passe">
                </div>

                <div class="formItem">
                    <label for="confirmPassword">Confirmer le mot de passe</label><br>
                    <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirmer le mot de passe">
                </div>

                <input type="submit" class="bouton" value="S'inscrire">

                <h5 class="signOrLog">
                    Déjà un compte ?
                    <a href="connexion.php">Connectez-vous</a>
                </h5>
            </form>
        </div>
   </section>
</body>
</html>
