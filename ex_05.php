<?php

function analisarTexto($texto) {
    $palavras = str_word_count($texto);
    $caracteres = strlen($texto);
    $vogaisRef = "aeiouáéíóúâêôãõAEIOUÁÉÍÓÚÂÊÔÃÕ";
    $consoantesRef = "bcdfghjklmnpqrstvwxyzBCDFGHJKLMNPQRSTVWXYZ";

    $qtdVogais = 0;
    $qtdConsoantes = 0;

    for ($i = 0; $i < strlen($texto); $i++) {
        $letra = $texto[$i];
        if (strpos($vogaisRef, $letra) !== false) {
            $qtdVogais++;
        } elseif (strpos($consoantesRef, $letra) !== false) {
            $qtdConsoantes++;
        }
    }

    return [
        "palavras" => $palavras,
        "caracteres" => $caracteres,
        "vogais" => $qtdVogais,
        "consoantes" => $qtdConsoantes
    ];
}

$texto = "Neymar Junior é o maior jogador de todos os tempos";
$resultado = analisarTexto($texto);

echo "Texto: " . $texto . "<br>";
echo "Número de palavras: " . $resultado["palavras"] . "<br>";
echo "Caracteres: " . $resultado["caracteres"] . "<br>";
echo "Número de vogais: " . $resultado["vogais"] . "<br>";
echo "Número de consoantes: " . $resultado["consoantes"] . "<br>";

?>