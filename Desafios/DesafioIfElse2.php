<?php
        $nota1 = 5.3;
        $nota2 = 5;
        $nota3 = 7;
        $media = ($nota1+$nota2+$nota3)/3;
        if($media >= 5.0){
            echo("Aluno Aprovado");
        }else{
            if(($media <= 4.9) && ($media >= 2.0)){
                echo("Aluno Recuperação");
            }else{
                if($media < 2.0){
                    echo("Aluno Reprovado");
                }
            }
        }
?>