<?php

function criptografarMensagem($texto)
{
    $nova = "";

    for ($i = 0; $i < strlen($texto); $i++) {
        $nova .= chr(ord($texto[$i]) + 3);
    }

    return $nova;
}

function descriptografarMensagem($texto)
{
    $nova = "";

    for ($i = 0; $i < strlen($texto); $i++) {
        $nova .= chr(ord($texto[$i]) - 3);
    }

    return $nova;
}

$mensagem = "NEYMAR!";

$cripto = criptografarMensagem($mensagem);

echo "Original: " . $mensagem . "<br>";
echo "Criptografada: " . $cripto . "<br>";
echo "Descriptografada: " . descriptografarMensagem($cripto);

?>