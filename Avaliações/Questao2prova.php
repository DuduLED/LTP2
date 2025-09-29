<?php
    $primeiroNome = "Fernanda Ferreira";
    $segundoNome = "Maria Luiza Moura";
    $primeiroNumero = 16;
    $segundoNumero = 125.55;
    $terceiroNumero = 2;
    $quartoNumero = 4;
    echo nl2br("Primeira Avaliação LTII - PHP: Questão 2 - Desenvolva a Atividade a seguir\n");
    echo nl2br("\nPrimeiro Nome : $primeiroNome\n");
    echo nl2br("Segundo Nome : $segundoNome\n");
    echo nl2br("\nPrimeiro Número : $primeiroNumero\n");
    echo ("Segundo Número : $segundoNumero");
    echo nl2br("\nTerceiro Número : $terceiroNumero\n");
    echo nl2br("Quarto Número : $quartoNumero\n");
    echo nl2br("\nPrimeiro Número >= SegundoNúmero = ");
    var_dump($primeiroNumero >= $segundoNumero);
    echo nl2br("\nSegundoNúmero != Primeiro Número = ");
    var_dump($segundoNumero != $primeiroNumero);
    echo nl2br("\nA raíz quadrada do Primeiro Número ($primeiroNumero) = ".sqrt($primeiroNumero)."\n");
    echo("O Primeiro Número ($primeiroNumero) elevado ao Terceiro Número($terceiroNumero) = ".pow($primeiroNumero,$terceiroNumero));
    echo nl2br("\nArredondando Segundo Número ($segundoNumero) = ".floor($segundoNumero)."\n");
    echo("O Primeiro Nome: $primeiroNome possui ".strlen($primeiroNome)." caracteres");
    echo nl2br("\nO Segundo Nome: $segundoNome com todos caracteres em Maiúsculo = ".strtoupper($segundoNome)."\n");
    echo("Primeiro Nome == Segundo Nome = ");
    var_dump($primeiroNome == $segundoNome);
    echo nl2br("\n O Primeiro Número ($primeiroNumero) multiplicado pelo Terceiro Número ($terceiroNumero) = ".$primeiroNumero*$terceiroNumero."\n");
    echo("O resto da divisão de (".($primeiroNumero * $terceiroNumero).") pelo Quarto Número ($quartoNumero) = ".($primeiroNumero * $terceiroNumero)%$quartoNumero);
?>