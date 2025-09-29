<?php
    $nota1 = $_GET['nota1'];
    echo(($nota1+$_GET['nota2']+$_GET['nota3'])/3 >= 8.0 ?"Aluno Aprovado" : "Aluno Reprovado");
?>