<?php

function analisarTexto($texto) {

$palavras = str_word_count($texto);  
$caracteres = strlen($texto);
$vogais = "aeiouáéíóúâêôãõAEIOUÁÉÍÓÚÂÊÔÃÕ";
$consoantes = "bcdfghijklmnpqrstvwxyzBCDFGHJKLMNPQRSTVWXYZ";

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
}

echo "Texto: " . "Neymar Junior é o maior jogador de todos os tempos" . "<br>";
echo "Número de palavras: " . str_word_count("Neymar Junior é o maior jogador de todos os tempos") . "<br>";
echo "Caracteres: " . strlen("Neymar Junior é o maior jogador de todos os tempos") . "<br>";
echo "Número de vogais: " . substr_count("Neymar Junior é o maior jogador de todos os tempos", "aeiouáéíóúAEIOUÁÉÍÓÚ") . "<br>";
echo "Número de consoantes: " . substr_count("Neymar Junior é o maior jogador de todos os tempos", "bcdfghijklmnpqrstvwxyzBCDFGHJKLMNPQRSTVWXYZ") . "<br>";

?>
