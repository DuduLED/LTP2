<?php
        $nota1 = 9;
        $nota2 = 9;
        $nota3 = 6.3;
        $nota4 = 5;
        $nomePessoa = "Matheus Alexandre";
        $faltas = 15;
        $media = ($nota1+$nota2+$nota3+$nota4)/4;
        $mensagem1 = "A média das notas do Aluno: $nomePessoa é: ".number_format($media, 2 , '.')." e a quantidade de faltas: $faltas, sua situação final é: Aprovado";
        $mensagem2 = "A média das notas do Aluno: $nomePessoa é: ".number_format($media, 2 , '.')." e a quantidade de faltas: $faltas, sua situação final é: Recuperação";
        $mensagem3 = "A média das notas do Aluno: $nomePessoa é: ".number_format($media, 2 , '.')." e a quantidade de faltas: $faltas, sua situação final é: Reprovado";

        if(($media >= 7.0) && ($faltas <= 20)){
            echo("$mensagem1");
        }else{
            if(($media <= 7.0) && ($media >= 2.0) && ($faltas <= 20)){
                echo("$mensagem2");
            }else{
                if(($media < 2.0) || ($faltas > 20)){
                    echo("$mensagem3");
                }
            }
        }
?>