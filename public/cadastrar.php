<?php

require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $tipo = $_POST['tipo'];
    $tamanho = $_POST['tamanho'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];

    $sql = "INSERT INTO cafes
            (nome, descricao, tipo, tamanho, preco, estoque)
            VALUES
            (:nome, :descricao, :tipo, :tamanho, :preco, :estoque)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nome' => $nome,
        ':descricao' => $descricao,
        ':tipo' => $tipo,
        ':tamanho' => $tamanho,
        ':preco' => $preco,
        ':estoque' => $estoque
    ]);

    echo "Café cadastrado com sucesso!";
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Cadastrar Café</title>
</head>

<body>

    <h1>☕ Cadastrar Café</h1>

    <form method="POST">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao"></textarea>

        <br><br>

        <label>Tipo:</label>
        <input type="text" name="tipo">

        <br><br>

        <label>Tamanho:</label>
        <input type="text" name="tamanho">

        <br><br>

        <label>Preço:</label>
        <input type="number" name="preco" step="0.01" required>

        <br><br>

        <label>Estoque:</label>
        <input type="number" name="estoque" min="0" required>

        <br><br>

        <button type="submit">Cadastrar</button>

    </form>

</body>
</html>