<?php
    $numero1 = 0;
    $mensagem1 = "$numero1 é: positivo";
    $mensagem2 = "$numero1 é: negativo";
    $mensagem3 = "$numero1 é: zero";
    if($numero1>0)
       {
        echo($mensagem1);
       }else{
        if($numero1<0)
        {
            echo($mensagem2);
        }else{
        echo($mensagem3);
        }
       }
?>