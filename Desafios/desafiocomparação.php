<?php
    $numeroPrimeiro = 10;
    $numeroSegundo = 7;
    $numeroTerceiro = 15;
    $nomePrimeiro = "Ricardo";
    $nomeSegundo = "ricardo";
    $nomeTerceiro = "Maria";

    echo nl2br("Resolva o problema a seguir: Utilize os Operadores de Comparação que foram até aqui estudados:\n");
    echo nl2br("\nPrimeiro Número = $numeroPrimeiro \n");
    echo ("Segundo Número = $numeroSegundo");
    echo nl2br("\nTerceiro Número = $numeroTerceiro ");
    echo nl2br("\nPrimeiro Nome = $nomePrimeiro \n");
    echo ("Segundo Nome = $nomeSegundo");
    echo nl2br("\nTerceiro Nome = $nomeTerceiro \n");

    echo nl2br("\nO Primeiro Nome é diferente do Segundo Nome : ");
    var_dump($nomePrimeiro != $nomeSegundo);
    echo nl2br("\nO Primeiro Nome é diferente do Terceiro Nome : ");
    var_dump($nomePrimeiro != $nomeTerceiro);
    echo nl2br("\nO Primeiro Nome é igual do Segundo Nome : ");
    var_dump($nomePrimeiro == $nomeSegundo);
    echo nl2br("\nO Primeiro Nome é igual do Terceiro Nome : ");
    var_dump($nomePrimeiro == $nomeTerceiro);
    
    echo nl2br("\n");
    echo nl2br("\nO Primeiro Número é diferente do Segundo Número : ");
    var_dump($numeroPrimeiro != $numeroSegundo);
    echo nl2br("\nO Primeiro Número é diferente do Terceiro Número : ");
    var_dump($numeroPrimeiro != $numeroTerceiro);
    echo nl2br("\nO Primeiro Número é igual do Segundo Número : ");
    var_dump($numeroPrimeiro == $numeroSegundo);
    echo nl2br("\nO Primeiro Número é igual do Terceiro Número : ");
    var_dump($numeroPrimeiro == $numeroTerceiro);

    echo nl2br("\n");
    echo nl2br("\nO Primeiro Número é identico ao Segundo Número : ");
    var_dump($numeroPrimeiro === $numeroSegundo);
    echo nl2br("\nO Primeiro Número é identico ao Terceiro Número : ");
    var_dump($numeroPrimeiro === $numeroTerceiro);
    echo nl2br("\nO Primeiro Número não é identico ao Segundo Número : ");
    var_dump($numeroPrimeiro !== $numeroSegundo);
    echo nl2br("\nO Primeiro Número não é identico ao Terceiro Número : ");
    var_dump($numeroPrimeiro !== $numeroTerceiro);

    echo nl2br("\n");
    echo nl2br("\nO Primeiro Número é maior que o Segundo Número : ");
    var_dump($numeroPrimeiro > $numeroSegundo);
    echo nl2br("\nO Primeiro Número é maior que o Terceiro Número : ");
    var_dump($numeroPrimeiro > $numeroTerceiro);
    echo nl2br("\nO Primeiro Número é menor que o Segundo Número : ");
    var_dump($numeroPrimeiro < $numeroSegundo);
    echo nl2br("\nO Primeiro Número é menor que o Terceiro Número : ");
    var_dump($numeroPrimeiro < $numeroTerceiro);

    echo nl2br("\n");
    echo nl2br("\nO Primeiro Número é maior ou igual ao Segundo Número : ");
    var_dump($numeroPrimeiro >= $numeroSegundo);
    echo nl2br("\nO Primeiro Número é maior ou igual ao Terceiro Número : ");
    var_dump($numeroPrimeiro >= $numeroTerceiro);
    echo nl2br("\nO Primeiro Número é menor ou igual ao Segundo Número : ");
    var_dump($numeroPrimeiro <= $numeroSegundo);
    echo nl2br("\nO Primeiro Número é menor ou igual ao Terceiro Número : ");
    var_dump($numeroPrimeiro <= $numeroTerceiro);
?>