<?php
    $diaSemana = 1;
    switch($diaSemana){
        case 1 : echo("Dia 1 - Domingo é final de semana");break;
        case 2 : echo("Dia 2 - Segunda é um dia útil");break;
        case 3 : echo("Dia 3 - Terça é um dia útil");break;
        case 4 : echo("Dia 4 - Quarta é um dia útil");break;
        case 5 : echo("Dia 5 - Quinta é um dia útil");break;
        case 6 : echo("Dia 6 - Sexta é um dia útil");break;
        case 7 : echo("Dia 7 - Sábado é um dia útil");break;
        default : echo("Não é um dia válido");
    }
?>