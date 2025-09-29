<?php
    $numeroPrimeiro = 12;
    $mensagem1 = "O número $numeroPrimeiro é: par";
    $mensagem2 = "O número $numeroPrimeiro é: ímpar";
    if($numeroPrimeiro % 2 == 0)
        {
            echo($mensagem1);
        }else{
            echo($mensagem2);
        }
?>