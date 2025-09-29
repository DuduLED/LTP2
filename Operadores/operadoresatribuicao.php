<?php 
    $primeiroNumero = 10;
    echo nl2br("O valor da variável Primeiro Número é: $primeiroNumero\n");
    //Trabalhando Operadores de atribuição aninhados
    echo("A forma aninhada da variável Primeiro Número é: ".
            $primeiroNumero = ($segundoNumero = 10)+ 15);
    echo nl2br("\n O valor da variável Primeiro Número é: $primeiroNumero ");
    echo nl2br("\n O valor da variável Segundo Nùmero é: $segundoNumero ");
    //Trabalhando Operadores de atribuição combinados
    echo nl2br("\nA forma combinada da variável Segundo Número é: ".
                $segundoNumero *= 4);
    echo nl2br("\n O valor da variável Primeiro Número é: $primeiroNumero ");
    echo nl2br("\n O valor da variável Segundo Nùmero é: $segundoNumero \n");
    //Trabalhando Operadores de atribuição referência
    echo("O valor da Variável Primeiro Número como referência ao Segundo Número é: ".
            $segundoNumero = $primeiroNumero);
    echo nl2br("\n O valor da variável Primeiro Número é: $primeiroNumero ");
    echo nl2br("\n O valor da variável Segundo Nùmero é: $segundoNumero \n");
?>