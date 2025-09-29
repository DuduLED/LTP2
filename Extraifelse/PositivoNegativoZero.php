<?php
    if(!empty($_GET['numero'])){
        $numero = $_GET['numero'];
    if($numero < 0){
        echo("O número é NEGATIVO");
    }else{
        if($numero > 0){
            echo("O número é POSITIVO");
        }
    }
    }else{
        echo("O número é ZERO");
    }
?>