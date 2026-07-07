<?php

function ordenarNomes($nomes) {
    sort($nomes);
    return $nomes;
}

$nomes = array("Eduardo", "Vozinha", "Carlos", "Beatriz", "Mateus");
$nomesordenados = ordenarNomes($nomes);

echo "Nomes originais: " . implode(", ", $nomes) . "<br>";
echo "Nomes ordenados: " . implode(", ", $nomesordenados) . "<br>";
echo "Total de nomes: " . count($nomes) . "<br>";

?>
