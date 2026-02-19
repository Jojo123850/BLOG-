<?php

require "connexion.php";

$data= $db ->prepare("SELECT * FROM articles");
$data->execute();
$results = $data-> fetchAll();
foreach($results as $result):?>

<article>
    <div> <h2 style="color: DeepPink;"><?= $result["titre"]?></h2></div> 
    <span>
        <p><?= $result["contenus"]?><p>
        <p> Edité le: <?= $result["dates"]?> </p>
    <span>
</article>
<?php
endforeach;
?>