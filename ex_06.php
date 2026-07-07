<?php

function converterTemperatura($valor, $origem, $destino) {
    if ($origem == "celsius") {
        $celsius = $valor;
    } elseif ($origem == "fahrenheit") {
        $celsius = ($valor - 32) * 5/9;
    } elseif ($origem == "kelvin") {
        $celsius = $valor - 273.15;
    }

    $fahrenheit = ($celsius * 9/5) + 32;
    $kelvin = $celsius + 273.15;

    if ($destino == "celsius") {
        return $celsius;
    } elseif ($destino == "fahrenheit") {
        return $fahrenheit;
    } elseif ($destino == "kelvin") {
        return $kelvin;
    }
}

echo "30°C em Fahrenheit: " . converterTemperatura(30, "celsius", "fahrenheit") . "F<br>";
echo "86°F em Celsius: " . converterTemperatura(86, "fahrenheit", "celsius") . "ºC<br>";
echo "303.15K em Celsius: " . converterTemperatura(303.15, "kelvin", "celsius") . "ºC<br>";

?>