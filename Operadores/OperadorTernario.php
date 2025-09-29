<?php
    $idade = $_GET['idade'];
    $cidade = $_GET['cidade'];
    echo $idade >= 18 ? "Maior de idade mora em $cidade" : "Menor de idade mora em $cidade";
    /*echo nl2br("\n");
    var_dump($_GET);*/
?>