<?php
        $nota1 = 5.1;
        $nota2 = 3;
        $media = ($nota1+$nota2)/2;
        if($media >= 5.0){
            echo("Aluno Aprovado");
        }else{
            if($media <= 4.9){
                echo("Aluno Reprovado");
            }
        }
?>