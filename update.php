<?php
require "connexion.php";

$id = $_GET['id'] ?? 0;

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $requete = "UPDATE articles SET titre = :titre, contenus = :contenus  WHERE id = :id";

    $data = $db->prepare($requete);
    $data->execute([
        'titre' => $_POST["titre"],
        'contenus' => $_POST['contenus'],
        'id' => $id
    ]);
}

// On récupère l'article
$data = $db->prepare("SELECT titre, contenus FROM articles WHERE id = :id");
$data->execute(['id' => $id]);

$articles = $data->fetch();
?>
<link rel="stylesheet" href="update.css">
<form method="POST">
    <h3>Ici la modification de votre article</h3>
    <label for="titre">Titre de l'article: </label><br>
    <input type="text" name="titre" value="<?= $articles["titre"] ?>"><br><br>
    <label for="contenus">Contenus de l'article: </label><br>
    <input type="text"name="contenus" value="<?= $articles["contenus"] ?>"><br><br>

    <input type="submit" name="update" value="Modifier">
    <a href="accueil.php">Retour à l'accueil</a>
</form>

