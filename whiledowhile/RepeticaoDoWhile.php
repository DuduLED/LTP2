<?php
    if(!empty($_GET['numero']) && is_numeric($_GET['numero'])){
    $numero = $_GET['numero'];
    $cont = 0;
    do{
        echo nl2br("O número é: ".$numero++."\n");
        $cont++;
    }while($cont < 5);
    }else{
        echo("Variável vazia ou não setada");
    }
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Repetição Do While</title>
</head>
<body>
    <form>
        <label>Informe um número: </label>
        <input type="text" name="numero" placeholder="Digite um número"/>
        <input type="submit" value="Enviar" />
    </form>
</body>
</html>