<?php

function calcularIMC($peso, $altura){
    return $peso / ($altura * $altura);
}

function validarEmail($email){
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

function gerarSenha(){
    return rand(1000,9999);
}
