<?php
require "connexion.php";


// Mise à jour de données dans la BDD
// UPDATE table SET colonne= :variable WHERE id= :variable

$requete = "DELETE FROM articles WHERE id = :id";

// Préparation de la requete
$data= $db->prepare($requete);

$id = $_GET['id'];

// Exécution de la requete
$data->execute([
  'id'=> $id
]);
header('Location: accueil.php');
?>