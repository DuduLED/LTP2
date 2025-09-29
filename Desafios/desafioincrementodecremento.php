<?php
    $numeroPrimeiro = 10;
    $numeroSegundo = 20;
    echo nl2br("A variável Primeiro Número tem valor: $numeroPrimeiro\n");
    echo nl2br("\nO primeiro número $numeroPrimeiro com Pré Incremento é: ".++$numeroPrimeiro."\n");
    echo ("Foi realizado um pós incremento no número ".$numeroPrimeiro++);
    echo nl2br("\nO primeiro Número com pós decremento é ".$numeroPrimeiro."\n");

    echo nl2br("\nA variável Primeiro Número tem valor: $numeroSegundo\n");
    echo nl2br("\nO primeiro número $numeroSegundo com Pré Incremento é: ".--$numeroSegundo."\n");
    echo ("Foi realizado um pós incremento no número ".$numeroSegundo--);
    echo nl2br("\nO segundo Número com pós decremento é ".$numeroSegundo."\n");
?>