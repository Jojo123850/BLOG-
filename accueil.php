<?php
session_start();
require "connexion.php";

// Vérification de la connexion
if (!isset($_SESSION["conn"]) || $_SESSION["conn"] !== true) {
    header("Location: index.php");
    exit();
}

// Message pour formulaire d'ajout
$message = "";

// Ajouter un nouvel article
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['titre'], $_POST['contenus'], $_POST['action']) && $_POST['action'] === 'add') {

    if (empty($_POST['titre']) || empty($_POST['contenus'])) {
        $message = "Tous les champs doivent être remplis.";
    } else {
        $titre = $_POST['titre'];
        $contenus = $_POST['contenus'];

        try {
            $sql = "INSERT INTO articles(titre, contenus) VALUES(:titre, :contenus)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                'titre' => $titre,
                'contenus' => $contenus,
            ]);
            $message = "Article enregistré avec succès!";
        } catch (PDOException $e) {
            $message = "Erreur lors de l'enregistrement : " . htmlspecialchars($e->getMessage());
        }
    }
}

// Récupération des articles
$stmt = $db->prepare("SELECT * FROM articles ORDER BY dates DESC");
$stmt->execute();
$results = $stmt->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Blog à Toto</title>
    <link rel="stylesheet" href="accueil.css">
</head>
<body>
<header>
    <a class="logo" href="index.php">Blog à Toto</a>
    <a class="btn" href="logout.php">Se déconnecter</a>
</header>

<h1>Bienvenue dans votre espace personnel</h1>
<h2>Les derniers articles</h2>

<?php foreach($results as $result): ?>
<article>
    <div>
        <h2 style="color: DeepPink;"><?= htmlspecialchars($result["titre"]) ?></h2>
    </div>
    <p><?= htmlspecialchars($result["contenus"]) ?></p>
    <p>Edité le: <?= htmlspecialchars($result["dates"]) ?></p>

    <!-- Boutons -->
    <form method="POST" action="delete.php" style="display:inline;">
        <input type="hidden" name="id" value="<?= (int)$result["id"] ?>">
        <input type="submit" class="btn" value="Supprimer l'article">
    </form>
    <a class="btn" href="update.php?id=<?= (int)$result["id"] ?>">Modifier l'article</a>
</article>
<?php endforeach; ?>

<h1>Ajouter un nouveau article</h1>
<form method="POST" action="#">
    <?php if($message) echo '<p>' . htmlspecialchars($message) . '</p>'; ?>
    <input type="hidden" name="action" value="add">

    <label for="titre">Titre de l'article :</label>
    <input type="text" name="titre" value="<?= isset($_POST['titre']) ? htmlspecialchars($_POST['titre']) : '' ?>">

    <label for="contenus">Contenus de l'article :</label>
    <input type="text" name="contenus" value="<?= isset($_POST['contenus']) ? htmlspecialchars($_POST['contenus']) : '' ?>">

    <input type="submit" value="Ajouter l'article">
</form>
</body>
</html>


