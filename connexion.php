<?php
try {
    $db = new PDO(
        'mysql:host=localhost;dbname=gestiondeblog;charset=utf8', 
        'root', //nom d'utilisateur de la base de données au moment du demarrage de Wamps
        '', //mot de passe associé à l'utilisateur(ici pas de mot de passe)
        //pour la gestion d'erreur
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION // active la gestion des erreurs
        ]
    );
} catch (Exception $e) {
    echo "Connexion refusée";
    exit();
}
?>