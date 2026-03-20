<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documdddent</title>
</head>
<body>
<form method="POST">
    Número: <input type="number" name="n">
    <input type="submit" value="Enviar">
</form>

<?php
if(isset($_POST["n"])){
    $n = $_POST["n"];
    $soma = 0;
    $i = 1;
    echo "a soma de 1 até $n: $soma";
    while($i <= $n){
        $soma += $i;
        $i++;
    }
    



}
?> 
</body>
</html>