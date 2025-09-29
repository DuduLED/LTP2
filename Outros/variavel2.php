<?php
        $numeroprimeiro = 40;
        $nomepessoa = "Fernando";
        $dinheirorecebido = 10.40;
        echo nl2br("O numeroprimeiro é: $numeroprimeiro\n");
        echo"$nomepessoa recebeu ".number_format($dinheirorecebido,2,',');
?>