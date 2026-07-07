<?php
$cpf = "173.876.890-13";


function mascararCpf($cpf) {
    return substr($cpf, 0, 9) . "**-**";
}

echo "Cpf Normal: " . "173.876.890-13" . "<br>";
echo "Cpf Mascarado: " . mascararCpf($cpf) . "<br>";

?>