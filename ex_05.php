<?php

function analisarTexto($texto) {

$texto = "Neymar Junior é o maior jogador de todos os tempos";
$palavras = str_word_count($texto);  
$caracteres = "abcdefghijklmnopqrstuvwxxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%¨&*";
$vogais = "aeiouáéíóúAEIOUÁÉÍÓÚ";
$consoantes = "bcdfghijklmnpqrstvwxyzBCDFGHJKLMNPQRSTVWXYZ";

}

echo "Texto: " . "Neymar Junior é o maior jogador de todos os tempos" . "<br>";
echo "Número de palavras: " . str_word_count("Neymar Junior é o maior jogador de todos os tempos") . "<br>";
echo "Caracteres: " . strlen("Neymar Junior é o maior jogador de todos os tempos") . "<br>";
echo "Número de vogais: " . substr_count("Neymar Junior é o maior jogador de todos os tempos", "aeiouáéíóúAEIOUÁÉÍÓÚ") . "<br>";
echo "Número de consoantes: " . substr_count("Neymar Junior é o maior jogador de todos os tempos", "bcdfghijklmnpqrstvwxyzBCDFGHJKLMNPQRSTVWXYZ") . "<br>";
?>
    

    