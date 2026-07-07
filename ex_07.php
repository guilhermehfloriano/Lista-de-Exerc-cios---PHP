<?php

function calculardesconto($valor) {
    if ($valor > 1000) {
        $desconto = 0.3;
    } elseif ($valor > 500) {
        $desconto = 0.2;
    } elseif ($valor > 100) {
        $desconto = 0.1;
    } else {
        $desconto = 0;
    }

    $valorcomdesconto = ($valor - ($valor * $desconto));

    return $valorcomdesconto;
}

$valor = 300;
$valorcomdesconto = calculardesconto($valor);

if ($valorcomdesconto < 100) {
    echo "O valor com desconto é: " . $valorcomdesconto . "<br>";
} else {
    echo "O valor com desconto é maior que 100" . "<br>";
}

echo "O valor original é: " . $valor . "<br>";
echo "Desconto de: R$" . ($valor - $valorcomdesconto) . "<br>";
echo "Valor final da compra: R$" . $valorcomdesconto . "<br>";

?>