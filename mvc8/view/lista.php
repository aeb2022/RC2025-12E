<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Lista de Alunos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<h1>Gestão de Alunos</h1>
<p><a href="index.php?acao=adicionar">➕ Adicionar novo aluno</a></p>
<hr>

<?php
if (!empty($_GET['mensagem'])) {
    echo "<p class='msg-sucesso'>" . htmlspecialchars($_GET['mensagem']) . "</p>";
}
?>

<ul>
<?php
if (!empty($alunos)) {
    foreach ($alunos as $a) {
        echo "<li>{$a['id']} - " . htmlspecialchars($a['nome']) . "</li>";
    }
} else {
    echo "<li><em>Não há alunos registados.</em></li>";
}
?>
</ul>

</body>
</html>