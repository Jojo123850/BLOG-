<?php
$message = " ";
// Vérifier si j'ai toutes les informations
// On va executer le code UNIQUEMENT si le formulaaire a été envoyé.
{
    if(
        empty($_POST['nom']) ||
        empty($_POST['pwd']) 
    ){
        $message = "Tous les champs doivent etre remplis.";
    } else {
        // Tous les champs sont remplis
        // trim() = supprime les espaces avant et après 
        $nom = $_POST['nom'];
        $pwd = trim($_POST['pwd']); 
            // Si on arrive ici, tout est OK, on peut HASH et enregistrer en BDD
            // Hasher le mot de passe
        $passwordHash = password_hash($pwd, PASSWORD_DEFAULT);

            try{
                require "connexion.php";
                // INSERT INTO table(colonne1, colonne2) VALUES(?, ?)
                $sql ="INSERT INTO users(nom,pwd) VALUES(:nom, :pwd)";
            
                // Préparation de la requete
                $data= $db-> prepare($sql);
                // executer la requete avec les bonnes données
                $data->execute(array(
                    'nom'=> $nom,
                    'pwd'=> $passwordHash,
                ));

                $message ="Utilisateur enregistré avec succès! ";
            } catch(PDOException $e){
                $message ="Erreur lors de l'enregistrement";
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
    <link rel="stylesheet" href="create.css">
</head>
<body>
    <h1>Bienvenue à Blog de Toto</h1>
  
<form action="#" method="post">
    <h2>On s'inscrit</h2>
     <?= $message?><br><br>
    <label for="nom">Nom :</label>
    <input type="text" name="nom" id="nom" placeholder="Votre nom">

    <label for="pwd">Mot de passe :</label>
    <input type="password" name="pwd" id="pwd" placeholder="Votre mot de passe">
     <p>Déjà un compte? <a href="index.php#connect">Se connecter</a></p>
     <a class="btn" href="index.php#connect">S'inscrire</a>
    
</form> 
</body>
</html>