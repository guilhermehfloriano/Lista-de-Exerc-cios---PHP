<?php

function inverteTexto() {
    $texto = "Flamengo";
    return strrev($texto);
    

}

echo "Texto normal: " . "Flamengo" . "<br>";

echo "Texto invertido: " . inverteTexto("Flamengo") . "<br>";

echo "Quantidade de caracteres: " . strlen("Flamengo");

?>

