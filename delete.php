<?php
session_start();
require "connexion.php";

if (!isset($_SESSION["conn"])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

    $requete = "DELETE FROM articles WHERE id = :id";
    $data = $db->prepare($requete);
    $data->execute(['id' => $id]);
}

header("Location: accueil.php");
exit();
?>