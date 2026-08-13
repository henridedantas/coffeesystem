<?php

require_once '../config/database.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die('ID do café não informado.');
}

$sql = "SELECT * FROM cafes WHERE id = :id";

$stmt = $pdo->prepare($sql);
$stmt->execute([':id' => $id]);

$cafe = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cafe) {
    die('Café não encontrado.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome = $_POST['nome'];
    $descricao = $_POST['descricao'];
    $tipo = $_POST['tipo'];
    $tamanho = $_POST['tamanho'];
    $preco = $_POST['preco'];
    $estoque = $_POST['estoque'];

    $sql = "UPDATE cafes SET
                nome = :nome,
                descricao = :descricao,
                tipo = :tipo,
                tamanho = :tamanho,
                preco = :preco,
                estoque = :estoque
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':nome' => $nome,
        ':descricao' => $descricao,
        ':tipo' => $tipo,
        ':tamanho' => $tamanho,
        ':preco' => $preco,
        ':estoque' => $estoque,
        ':id' => $id
    ]);

    header('Location: index.php');
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Editar Café</title>
</head>

<body>

    <h1>☕ Editar Café</h1>

    <form method="POST">

        <label>Nome:</label>
        <input
            type="text"
            name="nome"
            value="<?= htmlspecialchars($cafe['nome']) ?>"
            required
        >

        <br><br>

        <label>Descrição:</label>
        <textarea name="descricao"><?= htmlspecialchars($cafe['descricao']) ?></textarea>

        <br><br>

        <label>Tipo:</label>
        <input
            type="text"
            name="tipo"
            value="<?= htmlspecialchars($cafe['tipo']) ?>"
        >

        <br><br>

        <label>Tamanho:</label>
        <input
            type="text"
            name="tamanho"
            value="<?= htmlspecialchars($cafe['tamanho']) ?>"
        >

        <br><br>

        <label>Preço:</label>
        <input
            type="number"
            name="preco"
            step="0.01"
            value="<?= $cafe['preco'] ?>"
            required
        >

        <br><br>

        <label>Estoque:</label>
        <input
            type="number"
            name="estoque"
            min="0"
            value="<?= $cafe['estoque'] ?>"
            required
        >

        <br><br>

        <button type="submit">
            Salvar alterações
        </button>

    </form>

    <br>

    <a href="index.php">Voltar</a>

</body>

</html>