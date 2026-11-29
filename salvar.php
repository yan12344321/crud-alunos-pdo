<?php
require_once 'conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }

$id    = (int)($_POST['id'] ?? 0);
$nome  = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$idade = (int)($_POST['idade'] ?? 0);

if ($nome === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $idade < 1) {
    die('Dados inválidos. <a href="javascript:history.back()">Voltar</a>');
}

if ($id) {
    $sql = "UPDATE alunos SET nome = :nome, email = :email, idade = :idade WHERE id = :id";
    $params = [':nome' => $nome, ':email' => $email, ':idade' => $idade, ':id' => $id];
    $msg = 'editado';
} else {
    $sql = "INSERT INTO alunos (nome, email, idade) VALUES (:nome, :email, :idade)";
    $params = [':nome' => $nome, ':email' => $email, ':idade' => $idade];
    $msg = 'incluido';
}

$pdo->prepare($sql)->execute($params);
header("Location: index.php?msg=$msg");