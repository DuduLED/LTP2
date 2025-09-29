<?php
    $idade = 15;
    $aprovado = "sim";
    $mensagem1 = "Você foi aprovado no exame";
    $mensagem2 = "Você foi reprovado no exame";
    if(($idade >= 21) && ($aprovado == "sim"))
    {
        echo($mensagem1);
    }else{
        if(($idade < 21) && ($aprovado == "sim"))
        {
            echo($mensagem2);
        }else{
            if(($idade >= 21 ) && ($aprovado == "não"))
            {
                echo($mensagem2);
            }else{
                if(($idade < 21) && ($aprovado == "não"))
                {
                    echo($mensagem2);
                }
            }
        }
    }
?>