<<?php 

$img = "";
if($_SERVER["REQUEST_METHOD"]=="POST")
    {
        $img = $_POST["image"];
    }

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <input type="text" name="imagem" placeholder="Coloque a url da sua imagem. . .">
        <button>
            enviar imagem
        </button>
</form>
<div class="banner">
    <<?php if($img != ""): ?>
    <img src="<?=  $img ?>" alt="">
    <<?php else: ?>
        <h2>
            Sua imagem aparecera aqui
        </h2>
        <?php endif?>


</div>
    
</body>

</html>