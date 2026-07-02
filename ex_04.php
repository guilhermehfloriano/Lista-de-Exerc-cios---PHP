<?php

function gerarSenha() {

$senha = "";
$caracteres = "abcdefghijklmnopqrstuvwxxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%¨&*";
$i = 0;

for($i = 0; $i < 8; $i++) {
$senha = $senha . $caracteres[rand(0, strlen($caracteres) - 1)];
}

return $senha;

}

echo "Senha gerada: " . gerarSenha() . "<br>";

?>