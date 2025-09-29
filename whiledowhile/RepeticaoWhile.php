<?php
    if(!empty($_GET['numero']) && !empty($_GET['repeti'])){
        $numero = $_GET['numero'];
        $cont = 0;
        while ($cont < $_GET['repeti']){
            echo nl2br("O número é : $numero\n");
            $cont++;
            $numero++;
    }
    }else{
        if(!empty($_GET['numero'])){
        echo("O indice repeti não foi setado");
        }else{
            if(!empty($_GET['repeti'])){
            echo("O indice numero não foi setado");
            }else{
        echo("O indice numero e repeti não foram setados");
            }
        }
    }
?>