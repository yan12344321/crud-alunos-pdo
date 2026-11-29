<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $pdo->prepare("DELETE FROM alunos WHERE id = :id")->execute([':id' => $id]);
}
header('Location: index.php?msg=excluido');