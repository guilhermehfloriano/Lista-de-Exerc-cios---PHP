<?php

function calculardesconto() {
$desconto = 0.1;
$valor = 100;
$valorcomdesconto = ($valor - ($valor * $desconto));

return $valorcomdesconto;
}

$valorcomdesconto = calculardesconto();

if ($valorcomdesconto < 100) {
    echo "O valor com desconto é: " . $valorcomdesconto . "<br>";
} else {
    echo "O valor com desconto é maior que 100$" . "<br>";
}

echo "O valor original é: 100$" . "<br>";
echo "Desconto de: " . ($valor * $desconto) . "$<br>";
echo "Valor final da compra: " . $valorcomdesconto . "$<br>";

?>
