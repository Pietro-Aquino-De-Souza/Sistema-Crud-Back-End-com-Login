<?php
require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/conexao.php';

$id = (int)($_GET['id'] ?? 0);

if ($id <= 0) {
    header('Location: index.php?msg=erro');
    exit;
}

try {
    $stmt = $conexao->prepare("DELETE FROM produtos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    header('Location: index.php?msg=excluido');
} catch (PDOException $e) {
    header('Location: index.php?msg=erro');
}
exit;
