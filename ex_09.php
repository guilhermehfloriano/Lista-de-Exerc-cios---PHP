<?php

function analisarNumero($numero) {
    
 $paridade = ($numero % 2 == 0) ? "Par" : "Ímpar";
    $primo = "Sim";
    for ($i = 2; $i < $numero; $i++) {
        if ($numero % $i == 0) {
            $primo = "Não";
        }
    }






}

?>

