<?php
require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/conexao.php';

$busca = isset($_GET['busca']) ? trim($_GET['busca']) : '';

if ($busca !== '') {
    $stmt = $conexao->prepare(
        "SELECT * FROM produtos
         WHERE nome LIKE :b OR categoria LIKE :b
         ORDER BY id DESC"
    );
    $stmt->execute([':b' => "%$busca%"]);
} else {
    $stmt = $conexao->query("SELECT * FROM produtos ORDER BY id DESC");
}
$produtos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gerenciamento de Produtos</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <header>
    <h1>📦 Gerenciamento de Produtos</h1>
    <nav>
      <a href="index.php">Listar</a>
      <a href="cadastrar.php">Novo Produto</a>
      <a href="logout.php" style="float:right;">Sair</a>
    </nav>
  </header>

  <main>
    <?php if (isset($_GET['msg'])): ?>
      <?php
        $tipos = [
          'criado'   => ['sucesso', 'Produto cadastrado com sucesso!'],
          'editado'  => ['sucesso', 'Produto atualizado com sucesso!'],
          'excluido' => ['sucesso', 'Produto excluído com sucesso!'],
          'erro'     => ['erro',    'Ocorreu um erro na operação.'],
        ];
        $m = $tipos[$_GET['msg']] ?? null;
      ?>
      <?php if ($m): ?>
        <div class="msg msg-<?= $m[0] ?>"><?= htmlspecialchars($m[1]) ?></div>
      <?php endif; ?>
    <?php endif; ?>

    <div class="card">
      <div class="barra-topo">
        <h2>Produtos cadastrados</h2>
        <form class="busca" method="get" action="index.php">
          <input type="text" name="busca" placeholder="Pesquisar por nome ou categoria..."
                 value="<?= htmlspecialchars($busca) ?>">
          <button type="submit" class="btn btn-primary">Buscar</button>
          <?php if ($busca !== ''): ?>
            <a href="index.php" class="btn btn-secondary">Limpar</a>
          <?php endif; ?>
        </form>
      </div>

      <?php if (count($produtos) === 0): ?>
        <div class="vazio">Nenhum produto encontrado.</div>
      <?php else: ?>
        <div style="overflow-x:auto;">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Nome</th>
              <th>Categoria</th>
              <th>Quantidade</th>
              <th>Preço</th>
              <th>Data de cadastro</th>
              <th>Ações</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($produtos as $p): ?>
              <tr>
                <td><?= (int)$p['id'] ?></td>
                <td><?= htmlspecialchars($p['nome']) ?></td>
                <td><?= htmlspecialchars($p['categoria']) ?></td>
                <td><?= (int)$p['quantidade'] ?></td>
                <td>R$ <?= number_format((float)$p['preco'], 2, ',', '.') ?></td>
                <td><?= date('d/m/Y', strtotime($p['data_cadastro'])) ?></td>
                <td class="acoes">
                  <a href="editar.php?id=<?= (int)$p['id'] ?>" class="btn btn-warning">Editar</a>
                  <a href="excluir.php?id=<?= (int)$p['id'] ?>"
                     class="btn btn-danger"
                     onclick="return confirmarExclusao(event)">Excluir</a>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <script src="js/script.js"></script>
</body>
</html>
