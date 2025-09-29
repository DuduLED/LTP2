<?php
    $primeiroNumero = 10;
    $segundoNumero = 550.00;
    $terceiroNumero = 12;
    $primeiroNome = "Sandra de Sá";
    $segundoNome = "Paulo Henrique";
    $terceiroNome = "Romulo Pereira";
    echo nl2br("Primeira Avaliação LTII - PHP: Questão 1 - Desenvolva a Atividade a seguir\n");
    echo nl2br("\nPrimeiro Número : $primeiroNumero\n");
    echo ("Segundo Número : $segundoNumero");
    echo nl2br("\nTerceiro Número : $terceiroNumero\n");
    echo ("Primeiro Nome : $primeiroNome");
    echo nl2br("\nSegundo Nome : $segundoNome\n");
    echo nl2br("Primeiro Nome : $primeiroNome\n");
    echo nl2br("\n".strtolower($primeiroNome)." e ".strtoupper($terceiroNome)." são casados e $segundoNome é o único filho(a) do casal\n");
    echo("A média dos números ($primeiroNumero + $terceiroNumero)/2 = ".($primeiroNumero+$terceiroNumero)/2);
    echo nl2br("\n".strtoupper($segundoNome)." é estudante de medicina e gasta anualmente R$".number_format($segundoNumero * $terceiroNumero, 2 , '.')." com o curso");
?>