<?php

function estatisticasNumericas($numeros)
{
    $soma = 0;
    $maior = $numeros[0];
    $menor = $numeros[0];
    $pares = 0;
    $impares = 0;

    foreach ($numeros as $numero) {

        $soma += $numero;

        if ($numero > $maior) {
            $maior = $numero;
        }

        if ($numero < $menor) {
            $menor = $numero;
        }

        if ($numero % 2 == 0) {
            $pares++;
        } else {
            $impares++;
        }
    }

    $media = $soma / count($numeros);

    for ($i = 0; $i < count($numeros); $i++) {
        for ($j = $i + 1; $j < count($numeros); $j++) {
            if ($numeros[$i] > $numeros[$j]) {
                $aux = $numeros[$i];
                $numeros[$i] = $numeros[$j];
                $numeros[$j] = $aux;
            }
        }
    }

    $mediana = $numeros[(count($numeros) - 1) / 2];

    echo "Soma: $soma <br>";
    echo "Media: $media <br>";
    echo "Maior: $maior <br>";
    echo "Menor: $menor <br>";
    echo "Mediana: $mediana <br>";
    echo "Pares: $pares <br>";
    echo "Impares: $impares";
}

$numeros = [8, 5, 2, 9, 1];

estatisticasNumericas($numeros);

?>