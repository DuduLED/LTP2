<?php
        $nota1 = 3;
        $nota2 = 10;
        $nota3 = 9;
        $nota4 = 7;
        $nomePessoa = "Matheus Alexandre";
        $faltas = 17;
        $media = ($nota1+$nota2+$nota3+$nota4)/4;
        if(($media >= 7.0) && ($faltas <= 20)){
            echo("A média das notas do Aluno: $nomePessoa é: ".number_format($media, 2 , '.')." e a quantidade de faltas: $faltas, sua situação final é: Aprovado");
        }else{
            if(($media <= 7.0) && ($media >= 2.0) && ($faltas <= 20)){
                echo("A média das notas do Aluno: $nomePessoa é: ".number_format($media, 2 , '.')." e a quantidade de faltas: $faltas, sua situação final é: Recuperação");
            }else{
                if(($media < 2.0)||($faltas > 20)){
                    echo("A média das notas do Aluno: $nomePessoa é: ".number_format($media, 2 , '.')." e a quantidade de faltas: $faltas, sua situação final é: Reprovado");
                }
            }
        }
?>