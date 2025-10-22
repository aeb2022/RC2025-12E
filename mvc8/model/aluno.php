<?php
require_once __DIR__ . '/../config/db.php';

function listarAlunos() {
    $conn = ligarBD();
    $sql = "SELECT * FROM alunos ORDER BY id DESC";
    $res = mysqli_query($conn, $sql);

    $alunos = []; // $alunos = array();
    if ($res) {
        while ($linha = mysqli_fetch_assoc($res)) {
            array_push($alunos, $linha); // adiciona $linha ao array $alunos
        }
    }
    mysqli_close($conn);
    return $alunos;
}

function adicionarAluno($nome) {
    $conn = ligarBD();
    $nome = mysqli_real_escape_string($conn, $nome);
    $sql = "INSERT INTO alunos (nome) VALUES ('$nome')";
    mysqli_query($conn, $sql);
    mysqli_close($conn);
}
?>