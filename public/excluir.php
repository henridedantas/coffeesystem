<?php

require_once '../config/database.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die('ID do café não informado.');
}

$sql = "DELETE FROM cafes WHERE id = :id";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ':id' => $id
]);

header('Location: index.php');
exit;