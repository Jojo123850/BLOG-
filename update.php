<?php
session_start();
require "connexion.php";
$message = "";

if (!isset($_SESSION["conn"])) {
    header("Location: index.php");
    exit();
}
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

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


if (!$articles) {
    $message = ("Article introuvable.");
};

?>

<link rel="stylesheet" href="update.css">
<?php if ($articles): ?>
        <form method="POST">
            <?=$message?>
            <h3>Ici la modification de votre article</h3>
            <label for="titre">Titre de l'article: </label><br>
            <input type="text" name="titre" value="<?= htmlspecialchars($articles["titre"]) ?>"><br><br>
            <label for="contenus">Contenus de l'article: </label><br>
            <input type="text"name="contenus" value="<?= htmlspecialchars($articles["contenus"]) ?>"><br><br>

            <input type="submit" name="update" value="Mettre à jour l'article">
            <a href="accueil.php">Retour à l'accueil</a>
        </form>
<?php else: ?>
    <p >Article introuvable.</p>
<?php endif; ?>
