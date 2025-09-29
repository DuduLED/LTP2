<?php
    $primeiroLado = 20;
    $segundoLado = 29;
    $terceiroLado = 20;
    $escaleno = "O triângulo possui três lados diferentes, então ele é: escaleno";
    $equilatero = "O triângulo possui três lados iguais, então ele é: equilátero";
    $isoscele = "O triângulo possui dois lados iguais, então ele é: isósceles";
    if(($primeiroLado==$segundoLado)&&($primeiroLado==$terceiroLado)&&($segundoLado==$terceiroLado))
        {
            echo($equilatero);
        }else{
            if(($primeiroLado==$segundoLado) && ($segundoLado!=$terceiroLado) || ($primeiroLado!=$segundoLado)&&($segundoLado==$terceiroLado) || ($primeiroLado==$terceiroLado) && ($segundoLado!=$terceiroLado))
                {
                    echo($isoscele);
                }
                if(($primeiroLado!=$segundoLado)&&($segundoLado!=$terceiroLado))
                {
                    echo($escaleno);
                }
        }
?>