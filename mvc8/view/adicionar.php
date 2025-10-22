<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Adicionar Aluno</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<h1>Adicionar novo Aluno</h1>
<form method="post" action="index.php?acao=adicionar">
    <label>Nome:</label>
    <input type="text" name="nome" required>
    <button type="submit">Guardar</button>
</form>

<p><a href="index.php?acao=listar">Listar</a></p>

</body>
</html>