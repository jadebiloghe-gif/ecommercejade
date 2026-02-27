<?php
session_start();

$message = "";
// --- TRAITEMENT CONNEXION ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $mdp   = $_POST['mdp'] ?? '';

    try {
        $pdo = new PDO("mysql:host=localhost;dbname=shopee;charset=utf8", "root", "");
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT * FROM utilisateurs WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($mdp, $user['motdepasse'])) {
            
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];

            header("Location: index.php");
            exit;
        } else {
            $message = "Email ou mot de passe incorrect.";
        }

    } catch (PDOException $e) {
        $message = "Erreur : " . $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="connexion.css">
</head>
<body>

<header>
    <nav>
        <ul>
            <li><a href="accueil.html">Accueil</a></li>
            <li><a href="en-vente.html">En vente</a></li>
            <li><a href="categorie.html">Catégorie</a></li>
            <li><a href="product.html">Produits</a></li>
            <li><a href="blog.html">Blog</a></li>
            <li><a href="bientot.html">Bientôt à venir</a></li>
        </ul>
    </nav>
</header>

<main>
    <h1>Connexion</h1>

    <?php if (!empty($message)): ?>
        <p class="message"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>Email :</label>
        <input type="email" name="email" required>

        <label>Mot de passe :</label>
        <input type="password" name="mdp" required>

        <button type="submit">Se connecter</button>

        <p class="inscription-lien">
            Pas encore de compte ? <a href="inscription.php">Créer un compte</a>
        </p>
    </form>
</main>

<script src="connexion.js"></script>
</body>
</html>
