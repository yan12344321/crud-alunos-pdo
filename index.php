<?php
require_once 'conexao.php';

$q = trim($_GET['q'] ?? '');
$stmt = $pdo->prepare("SELECT * FROM alunos WHERE nome LIKE :q OR email LIKE :q ORDER BY nome");
$stmt->execute([':q' => "%$q%"]);
$alunos = $stmt->fetchAll();

$msg = $_GET['msg'] ?? '';
$mensagens = [
    'incluido'  => 'Aluno cadastrado com sucesso!',
    'editado'   => 'Aluno atualizado com sucesso!',
    'excluido'  => 'Aluno excluído com sucesso!',
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Sistema Escola</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h1>Sistema Escola</h1>

  <?php if (isset($mensagens[$msg])): ?>
    <div class="alerta"><?= $mensagens[$msg] ?></div>
  <?php endif; ?>

  <div class="barra">
    <form method="get" class="busca">
      <input type="text" name="q" placeholder="Buscar por nome ou e-mail" value="<?= htmlspecialchars($q) ?>">
      <button type="submit">Buscar</button>
    </form>
    <a class="btn verde" href="form.php">+ Novo aluno</a>
  </div>

  <table>
    <thead>
      <tr><th>ID</th><th>Nome</th><th>E-mail</th><th>Idade</th><th>Ações</th></tr>
    </thead>
    <tbody>
    <?php foreach ($alunos as $a): ?>
      <tr>
        <td><?= $a['id'] ?></td>
        <td><?= htmlspecialchars($a['nome']) ?></td>
        <td><?= htmlspecialchars($a['email']) ?></td>
        <td><?= $a['idade'] ?></td>
        <td class="acoes">
          <a class="btn azul" href="form.php?id=<?= $a['id'] ?>">Editar</a>
          <form method="post" action="excluir.php" data-confirma="Excluir <?= htmlspecialchars($a['nome']) ?>?">
            <input type="hidden" name="id" value="<?= $a['id'] ?>">
            <button type="submit" class="btn vermelho">Excluir</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
    <?php if (!$alunos): ?>
      <tr><td colspan="5" class="vazio">Nenhum aluno encontrado.</td></tr>
    <?php endif; ?>
    </tbody>
  </table>
</div>
<script src="script.js"></script>
</body>
</html>