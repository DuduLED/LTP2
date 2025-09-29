<?php
    $numeroPrimeiro = 15;
    $numeroSegundo = 2;
    echo("$numeroPrimeiro + $numeroSegundo = ".$numeroPrimeiro + $numeroSegundo);
    echo nl2br("\n$numeroPrimeiro - $numeroSegundo = ".$numeroPrimeiro - $numeroSegundo."\n");
    echo("$numeroPrimeiro * $numeroSegundo = ".$numeroPrimeiro * $numeroSegundo);
    echo nl2br("\n$numeroPrimeiro / $numeroSegundo = ".$numeroPrimeiro/$numeroSegundo."\n");
    echo("$numeroPrimeiro mod $numeroSegundo = ".$numeroPrimeiro % $numeroSegundo);
    echo nl2br("\n$numeroPrimeiro elevado $numeroSegundo = ".$numeroPrimeiro ** $numeroSegundo."\n");
    echo("A inversão de $numeroPrimeiro é: ".-$numeroPrimeiro);
    echo nl2br("\nA inversão de $numeroSegundo é: ".-$numeroSegundo);
?>