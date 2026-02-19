<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajout d'un nouveau article</title>
    <link rel="stylesheet" href="accueil.css">

</head>
<body>
<header>
        <a class="logo" href="index.php">Blog à Toto</a>
        <a class="btn"  href="logout.php">Se déconnecter</a>
</header>

<h1>Bienvenue  dans votre espace personnel</h1>
<h2>Les derniers articles</h2>

<?php

require "connexion.php";

$data= $db ->prepare("SELECT * FROM articles");
$data->execute();
$results = $data-> fetchAll();
foreach($results as $result):?>

<article>
    <div> <h2 style="color: DeepPink;"><?= $result["titre"]?></h2></div> 
    <span>
        <p>
            <?= $result["contenus"]?>
        </p>
        <p> Edité le: <?= $result["dates"]?> </p>
    
    <span>
    <a class="btn"  href="delete.php?id=<?= $result["id"]?>">Suppimer l'article</a> 
     <a class="btn"  href="update.php?id=<?= $result["id"]?>">Modifier l'article</a>  
       <a class="btn"  href="index.php">Retour à l'accueil</a>
    
     
</article>

<?php
endforeach;
?>




<?php
$message = "";
 require "connexion.php";
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (empty($_POST['titre']) || empty($_POST['contenus'])) {
        $message = "Tous les champs doivent être remplis.";
    } else {

        $titre = $_POST['titre'];
        $contenus = $_POST['contenus'];
                try{
                require "connexion.php";
                // INSERT INTO table(colonne1, colonne2) VALUES(?, ?)
                $sql ="INSERT INTO articles(titre, contenus) VALUES(:titre, :contenus)";
            
                // Préparation de la requete
                $data= $db-> prepare($sql);
                // executer la requete avec les bonnes données
                $data->execute(array(
                    'titre'=> $titre,
                    'contenus'=> $contenus,
                ));

                $message ="Article enregistré avec succès! ";
            } catch(PDOException $e){
                $message ="Erreur lors de l'enregistrement : ".$e->getMessage();
            }
    }
    };

?>





   <h1>Ajouter un nouveau article</h1>
  
<form action="#" method="post">
     <?= $message?>
    <label for="titre">Titre de l'article :</label>
       <input type="text" name="titre">

    <label for="contenus">Contenus de l'artcile :</label>
     <input type="text" name="contenus">
     <input type="submit" value="Ajouter l'article">
      <a class="btn" href="index.php">Retour à l'accueil</a>
</form> 


