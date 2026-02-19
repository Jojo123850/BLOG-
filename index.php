<?php
require "connexion.php";
$message = " ";

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    if(
        empty($_POST['nom']) ||
        empty($_POST['password']) 
    ){
        $message = "Tous les champs doivent etre remplis.";


    } else {
        // Tous les champs sont remplis
        // trim() = supprime les espaces avant et après 
        $nom = trim($_POST['nom']);
        $pwd = trim($_POST['password']); 
        $user = [
            "nom" => $nom,
            "pwd" => $pwd
        ];
        //  $jojo = "789012";
        //     echo password_hash($jojo, PASSWORD_DEFAULT ) ;
    
    $conn= false;
    require "connexion.php";
    $data = $db->prepare("SELECT * FROM users WHERE nom= :nom");

    $data->execute(["nom" => $nom]);
    $result = $data->fetch();
    if ($result && $result["nom"] === $user["nom"] && password_verify($pwd, $result["pwd"])) {
            $conn = true;
             $_SESSION["conn"] = $conn;
             $_SESSION["nom"] = $result["nom"];
          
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
    <title>Inscription d'un utilisateur</title>
    <link rel="stylesheet" href="style.css">
    
</head>
<body>
    <header>
        <h1>Blog à Toto</h1>
       
    </header>

<?php include "read.php"?>
  
     <form method="post" class="formulaire">
        <?= $message?> 
        <h2>Veuillez vous connectez ! </h2>
        <label for="nom">Nom :</label>
        <input type="text" name="nom" placeholder="Votre nom">


        <label for="mot de passe">Mot de passe:</label>
        <input type="password" name="password" placeholder="Votre mot de passe">
    
         <input class=".btn" type="submit" value="Se connecter">
     
        </form>
 
</body>

</html> 