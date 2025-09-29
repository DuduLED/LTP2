<?php
    $numero1 = 10;
    $numero2 = 5;
    $numero3 = "10";
    //Não se pode usar echo para apresentar valor falso
    /*echo("$numero1 == $numero2 : ".($numero1 == $numero2));
    echo nl2br("\n$numero1 != $numero2 : ".($numero1 != $numero2));*/
    
    //Trabalhando operador de comparação : Igual e Diferente
    echo("$numero1 == $numero2 : ");
    var_dump($numero1 == $numero2);
    echo nl2br("\n$numero1 != $numero2 : ");
    var_dump($numero1 != $numero2);

    //Trabalhando operador de comparação : Marior e Menor
    echo nl2br("\n$numero1 > $numero2 : ");
    var_dump($numero1 > $numero2);
    echo nl2br("\n$numero1 < $numero2 : ");
    var_dump($numero1 < $numero2);

    //Trabalhando operador de comparação : Marior que e Menor que
    echo nl2br("\n$numero1 >= $numero2 : ");
    var_dump($numero1 >= $numero2);
    echo nl2br("\n$numero1 <= $numero2 : ");
    var_dump($numero1 <= $numero2);
    echo nl2br("\n$numero2 >= $numero2 : ");
    var_dump($numero2 >= $numero2);

    //Trabalhando operador de comparação : Identico e Não Identico
    echo nl2br("\n$numero1 === $numero3 : ");
    var_dump($numero1 === $numero3);
    echo nl2br("\n$numero1 !== $numero3 : ");
    var_dump($numero1 !== $numero3);
?>