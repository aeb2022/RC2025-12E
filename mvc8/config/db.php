<?php

function ligarBD() {
    $servername = "mariadb";
    $database = "escola1";
    $username = "root";
    $password = "root";
    $ligacao = mysqli_connect($servername, $username, $password, $database);
    if (!$ligacao) {
        die("Erro na ligação: " . mysqli_connect_error());
    }
    return $ligacao;
}
?>