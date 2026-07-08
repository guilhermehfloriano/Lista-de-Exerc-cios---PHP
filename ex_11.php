<?php

function formatarTexto($texto)
{
    echo "Maiúsculas: " . strtoupper($texto) . "<br>";
    echo "Minúsculas: " . strtolower($texto) . "<br>";
    echo "Primeira letra de cada palavra: " . ucwords(strtolower($texto)) . "<br>";
    echo "Quantidade de caracteres: " . strlen($texto);
}

$texto = "Oi, Boa noite! Sera que vai ter gol do Rayan hoje?";

formatarTexto($texto);

?>