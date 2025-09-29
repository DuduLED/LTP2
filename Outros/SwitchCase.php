<?php
    $numero = $_GET['numero'];
    switch($numero){
        case 0 : echo("Foi escolhido o digito Zero");break;
        case 1 : echo("Foi escolhido o digito Um");break;
        case 2 : echo("Foi escolhido o digito Dois");break;
        case 3 : echo("Foi escolhido o digito Três");break;
        case 4 : echo("Foi escolhido o digito Quatro");break;
        case 5 : echo("Foi escolhido o digito Cinco");break;
        case 6 : echo("Foi escolhido o digito Seis");break;
        default : echo("Caso inexistente");
    }
    /*echo nl2br("\n");
    var_dump($_GET);*/
?>