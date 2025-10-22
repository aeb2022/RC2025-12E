<?php
require_once __DIR__ . '/../model/aluno.php';

$acao = $_GET['acao'] ?? 'listar'; // ação padrão: listar

if ($acao == 'adicionar') {
    if (!empty($_POST['nome'])) { // Se o formulário foi submetido
        adicionarAluno($_POST['nome']);
        header("Location: index.php?acao=listar&mensagem=Aluno+adicionado!");
        exit;
    }
    include __DIR__ . '/../view/adicionar.php';
}
else { // listar
    $alunos = listarAlunos();
    include __DIR__ . '/../view/lista.php';
}
?>