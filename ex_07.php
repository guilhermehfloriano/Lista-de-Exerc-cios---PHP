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

$valor = 100;
$valorcomdesconto = calculardesconto($valor);

if ($valorcomdesconto < 100) {
    echo "O valor com desconto é: " . $valorcomdesconto . "<br>";
} else {
    echo "O valor com desconto é maior que 100$" . "<br>";
}

echo "O valor original é: 100$" . "<br>";
echo "Desconto de: " . ($valor * $desconto) . "$<br>";
echo "Valor final da compra: " . $valorcomdesconto . "$<br>";

?>
