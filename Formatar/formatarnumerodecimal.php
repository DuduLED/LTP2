<?php
    $numeroDecimal = 176.4096;
    echo("O número $numeroDecimal foi formatado com apenas duas casas decimais utilizando ponto: ".number_format($numeroDecimal, 2 ,'.'));
    echo nl2br("\nO número $numeroDecimal foi formatado com apenas tres casas decimais utilizando virgula: ".number_format($numeroDecimal, 3 ,','));
?>