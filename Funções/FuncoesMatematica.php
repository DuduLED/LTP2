<?php 
    $primeiroNumero = 10;
    $segundoNumero = 2;
    $terceiroNumero = 3.7;

    echo("O valor do número $terceiroNumero arrendondado é: ".round($terceiroNumero));
    echo nl2br("\nO valor do número $terceiroNumero arrendondado é: ".floor($terceiroNumero)."\n");
    echo("O valor do número $terceiroNumero arrendondado é: ".ceil($terceiroNumero));
    echo nl2br("\nO primeiro número $primeiroNumero elevado ao Segundo Número $segundoNumero é : ".
                    pow($primeiroNumero ,$segundoNumero)."\n");
    echo ("A raíz quadrada de pow (". (pow($primeiroNumero ,$segundoNumero)).") é: ".
            sqrt(pow($primeiroNumero ,$segundoNumero)));
?>