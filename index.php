<?php
// Formulaire de connexion sécurisé
session_start();
require "connexion.php";

// Message à afficher à l'utilisateur
$message = "";

// Si le formulaire est soumis
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Vérification que les champs ne sont pas vides
    if (empty($_POST['nom']) || empty($_POST['password'])) {
        $message = "Tous les champs doivent être remplis.";
    } else {
        $nom = trim($_POST['nom']);
        $pwd = trim($_POST['password']);

        // Récupérer l'utilisateur correspondant au nom
        $stmt = $db->prepare("SELECT * FROM users WHERE nom = :nom");
        $stmt->execute(['nom' => $nom]);

        // Pour récuperer ma donnée
        $user = $stmt->fetch();

        // Vérifier le mot de passe haché
        if ($user && password_verify($pwd, $user['pwd'])) {
            // Connexion réussie : créer la session
            $_SESSION['conn'] = true;
            $_SESSION['nom'] = $user['nom'];
             $message = "Connexion réussie";
            // Redirection vers accueil.php
            header("Location: accueil.php");
            exit();
        } else {
            $message = "Identifiant ou mot de passe incorrect";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion utilisateur - Blog à Toto</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <h1>Blog à Toto</h1>
    </header>

    <main>
        <?php include "read.php";?>
        

        <?php if ($message): ?>
            <p><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>

        <form method="POST" class="formulaire">
            <h2 id="connect">Veuillez vous connecter</h2>
            <label for="nom">Nom :</label>
            <input type="text" name="nom" id="nom" placeholder="Votre nom" required>

            <label for="password">Mot de passe :</label>
            <input type="password" name="password" id="password" placeholder="Votre mot de passe" required>
            <p>Pas encore connecté ? <a href="create.php">S'inscrire</a></p>
            <input type="submit" class="btn" value="Se connecter">
        </form>
    </main>
</body>
</html>