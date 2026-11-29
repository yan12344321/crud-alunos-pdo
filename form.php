<?php
require_once 'conexao.php';

$aluno = ['id' => '', 'nome' => '', 'email' => '', 'idade' => ''];
$id = (int)($_GET['id'] ?? 0);

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM alunos WHERE id = :id");
    $stmt->execute([':id' => $id]);
    $aluno = $stmt->fetch();
    if (!$aluno) { header('Location: index.php'); exit; }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $id ? 'Editar' : 'Novo' ?> aluno</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container pequeno">
  <h1><?= $id ? 'Editar aluno' : 'Novo aluno' ?></h1>

  <form method="post" action="salvar.php" class="formulario">
    <input type="hidden" name="id" value="<?= $aluno['id'] ?>">

    <label>Nome
      <input type="text" name="nome" maxlength="100" required value="<?= htmlspecialchars($aluno['nome']) ?>">
    </label>
    <label>E-mail
      <input type="email" name="email" maxlength="150" required value="<?= htmlspecialchars($aluno['email']) ?>">
    </label>
    <label>Idade
      <input type="number" name="idade" min="1" max="120" required value="<?= $aluno['idade'] ?>">
    </label>

    <div class="botoes">
      <button type="submit" class="btn verde">Salvar</button>
      <a class="btn cinza" href="index.php">Cancelar</a>
    </div>
  </form>
</div>
</body>
</html>