<?php
    $ditadoGalinha ="  De grão em grão, a galinha enche o papo  ";
    echo nl2br("Segue o texto de um velho ditado popular, faça a analise do texto com as funções de strigs até aqui estudadas\n");
    echo nl2br("\n$ditadoGalinha\n");
    echo nl2br("\nO texto tem ".strlen($ditadoGalinha)." caracteres\n");
    echo("A palavra galinha começa na posição: ".strpos($ditadoGalinha,'galinha'));
    echo nl2br("\nO texto todo em letras minúsculas: ".strtolower($ditadoGalinha)."\n");
    echo ("O texto todo em letras maiúsculas: ".strtoupper($ditadoGalinha)." ");
    echo nl2br("\nParte do texto: ".substr($ditadoGalinha,14)."\n");
    echo("A palavra grão aparece ".substr_count($ditadoGalinha,'grão')." no texto");
    echo nl2br("\nO texto tem ".strlen(trim($ditadoGalinha))." carcteres sem os espaços finais e iniciais");
?>