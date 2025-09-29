<?php
    $numero1 = 12;
    $numero2 = 10;
    $nome1 = "Andre";
    $nome2 = "andre";
    echo("($nome1 == $nome2) && ($numero1 > $numero2) : ");
    var_dump(($nome1 == $nome2) && ($numero1 > $numero2));
    echo nl2br("\n($numero2 <= $numero1) || ($numero1 == $numero1 ) : ");
    var_dump(($numero2 <= $numero1) || ($numero1 == $numero1 ));
    echo nl2br("\n($numero2 > $numero1) xor (".strlen($nome1)." == $numero1 ) : ");
    var_dump(($numero2 > $numero1) xor (strlen($nome1) == $numero1 ));
    echo nl2br("\n!($numero1 >= $numero2)");
    var_dump(!($numero1 >= $numero2));
?>