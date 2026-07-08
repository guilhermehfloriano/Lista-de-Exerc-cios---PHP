<?php

function analisarProdutos($produtos)
{
    $maisCaro = $produtos[0];
    $maisBarato = $produtos[0];
    $soma = 0;

    foreach ($produtos as $produto) {
        if ($produto["preco"] > $maisCaro["preco"]) {
            $maisCaro = $produto;
        }

        if ($produto["preco"] < $maisBarato["preco"]) {
            $maisBarato = $produto;
        }

        $soma += $produto["preco"];
    }

    $media = $soma / count($produtos);

    echo "Produto mais caro: " . $maisCaro["nome"] . " - R$ " . $maisCaro["preco"] . "<br>";
    echo "Produto mais barato: " . $maisBarato["nome"] . " - R$ " . $maisBarato["preco"] . "<br>";
    echo "Média dos preços: R$ " . number_format($media, 2) . "<br>";

    $pesquisa = "Arroz";

    foreach ($produtos as $produto) {
        if ($produto["nome"] == $pesquisa) {
            echo "Produto encontrado: " . $produto["nome"] . " - R$ " . $produto["preco"];
        }
    }
}

$produtos = [
    ["nome"=>"Feijão","preco"=>25],
    ["nome"=>"Licor","preco"=>10],
    ["nome"=>"Macarrão","preco"=>8],
    ["nome"=>"Farofa","preco"=>7]
];

analisarProdutos($produtos);

?>