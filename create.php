<?php
$message = "";
 require "connexion.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (empty($_POST['nom']) || empty($_POST['contenus'])) {
        $message = "Tous les champs doivent être remplis.";
    } else {

        $nom = $_POST['nom'];
        $categories = $_POST['categories'];

  
        try{
                require "connexion.php";
                // INSERT INTO table(colonne1, colonne2) VALUES(?, ?)
                $sql ="INSERT INTO articles(nom, contenus) VALUES(:nom, :contenus)";
            
                // Préparation de la requete
                $data= $db-> prepare($sql);
                // executer la requete avec les bonnes données
                $data->execute(array(
                    'nom'=> $nom,
                    'categories'=> $categories,
                    'priorites'=> $priorites,
                    'statut'=> $statut,
                ));

                $message ="Utilisateur enregistré avec succès! ";
            } catch(PDOException $e){
                $message ="Erreur lors de l'enregistrement : ".$e->getMessage();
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
   <h1>Mon To do List</h1>
   <?= $message?>
<form action="#" method="post">
    <label for="nom">Nom :</label>
       <input type="text" name="nom">

    <label>Catégories :</label>
     <input type="text" name="categories">

    <label for="priority">Priority :</label>
   <input type="checkbox" name="priorites" value="1">
    
    <label for="statut">statut:</label>
    <input type="checkbox" name="statut" value="1">
    <input type="submit" value="Ajouter la tache">
</form> 
  <?php require "read.php" ;?>
</body>
</html>