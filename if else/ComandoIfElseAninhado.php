<?php
        $idade = 14;
        $testePratico = true;
        
        if(($idade >= 18) && ($testePratico == true)){
            echo("Pode Retirar CNH");
        }
        else{
            if(($idade < 18) && ($testePratico == false)){
                echo("Não está apto Reprovado teste prático e não tem idade");
            }else{
                if($idade < 18){
                    echo("Reprovado pela Idade");
                }else{
                    echo("Reprovado pelo Teste Prático");
                }
            }
        }
?>