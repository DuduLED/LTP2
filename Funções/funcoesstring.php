<?php
    $nomePessoa = "  Caio Ferreira Oliveira Ferreira  ";
    echo("O valor da variável Nome Pessoa é: $nomePessoa");
    echo nl2br("\nO nome $nomePessoa tem ".strlen($nomePessoa)." caracteres\n");
    echo("O sobrenome Ferreira  aparece a partir da posição: ".strpos($nomePessoa,'Ferreira'));
    echo nl2br("\nO nome ".strtolower($nomePessoa)." tem todas as letras em minúsculo\n");
    echo ("O nome ".strtoupper($nomePessoa)." tem todas as letras em maiúsculo");
    echo nl2br("\nO nome $nomePessoa tem como último sobrenome ".substr($nomePessoa,14)."\n");
    echo("O nome $nomePessoa possui ".substr_count($nomePessoa,'Ferreira')." sobrenomes iguais");
    echo nl2br("\nO nome $nomePessoa tem sem os espaços no início e fim ".strlen(trim($nomePessoa))."caracteres");
?>