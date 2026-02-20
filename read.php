<?php

require "connexion.php";

$data= $db ->prepare("SELECT * FROM articles");
$data->execute();
$results = $data-> fetchAll();
foreach($results as $result):?>

<article>
    <div> <h2 style="color: DeepPink;"><?= htmlspecialchars($result["titre"])?></h2></div> 
    
    <p><?= htmlspecialchars($result["contenus"])?></p>
    <p> Edité le: <?= htmlspecialchars($result["dates"])?> </p>
</article>
<?php
endforeach;
?>
