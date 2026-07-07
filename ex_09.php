<?php

function analisarNumero($numero) {
    
 $paridade = ($numero % 2 == 0) ? "Par" : "Ímpar";
    $primo = "Sim";
    for ($i = 2; $i < $numero; $i++) {
        if ($numero % $i == 0) {
        $primo = "Não";
        }
    }

    if ($numero < 2) {
        $primo = "Não";
    }

    $soma = 0;
    for ($i = 1; $i < $numero; $i++) {
        if ($numero % $i == 0) {
        $soma += $i;
        }
    }
    $perfeito = ($soma == $numero) ? "Sim" : "Não";

    return [$paridade, $primo, $perfeito];
}

$numero = 28;
$resultado = analisarNumero($numero);

echo "Número: " . $numero . "<br>";
echo "Paridade: " . $resultado[0] . "<br>";
echo "É primo? " . $resultado[1] . "<br>";
echo "É perfeito? " . $resultado[2] . "<br>";

?>

