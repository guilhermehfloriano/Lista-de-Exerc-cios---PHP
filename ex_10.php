<?php

function calcularMedia($notas)
{
    $maior = $notas[0];
    $menor = $notas[0];
    $soma = 0;

    foreach ($notas as $nota) {
        if ($nota > $maior) {
            $maior = $nota;
        }

        if ($nota < $menor) {
            $menor = $nota;
        }

        $soma += $nota;
    }

    $media = $soma / count($notas);

    if ($media >= 7) {
        $situacao = "Aprovado";
    } elseif ($media >= 5) {
        $situacao = "Recuperação";
    } else {
        $situacao = "Reprovado";
    }
    
    echo "Maior nota: " . $maior . "<br>";
    echo "Menor nota: " . $menor . "<br>";
    echo "Média: " . number_format($media, 2) . "<br>";
    echo "Situação: " . $situacao;
}

$notas = [8, 6, 9, 7];
calcularMedia($notas);

?>