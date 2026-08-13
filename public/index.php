<?php

require_once '../config/database.php';

$sql = "SELECT * FROM cafes ORDER BY id DESC";
$stmt = $pdo->query($sql);

$cafes = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Coffee Shop</title>
</head>

<body>

    <h1>☕ Coffee Shop</h1>

    <a href="cadastrar.php">Cadastrar café</a>

    <h2>Cafés cadastrados</h2>

    <?php if (count($cafes) === 0): ?>

        <p>Nenhum café cadastrado.</p>

    <?php else: ?>

        <?php foreach ($cafes as $cafe): ?>

            <div>

                <h3><?= htmlspecialchars($cafe['nome']) ?></h3>

                <p>
                    <?= htmlspecialchars($cafe['descricao']) ?>
                </p>

                <p>
                    Tipo: <?= htmlspecialchars($cafe['tipo']) ?>
                </p>

                <p>
                    Tamanho: <?= htmlspecialchars($cafe['tamanho']) ?>
                </p>

                <p>
                    Preço: R$ <?= number_format($cafe['preco'], 2, ',', '.') ?>
                </p>

                <p>
                    Estoque: <?= $cafe['estoque'] ?>
                </p>

                <a href="editar.php?id=<?= $cafe['id'] ?>">
                    Editar
                </a>

                |

                <a href="excluir.php?id=<?= $cafe['id'] ?>"
                   onclick="return confirm('Deseja realmente excluir este café?')">
                    Excluir
                </a>

                <hr>

            </div>

        <?php endforeach; ?>

    <?php endif; ?>

</body>

</html>