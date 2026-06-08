<?php
require_once __DIR__ . '/php/auth.php';
require_once __DIR__ . '/php/conexao.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) {
    header('Location: index.php?msg=erro');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome          = trim($_POST['nome'] ?? '');
    $descricao     = trim($_POST['descricao'] ?? '');
    $categoria     = trim($_POST['categoria'] ?? '');
    $quantidade    = (int)($_POST['quantidade'] ?? 0);
    $preco         = (float)str_replace(',', '.', $_POST['preco'] ?? '0');
    $data_cadastro = $_POST['data_cadastro'] ?? date('Y-m-d');

    if ($nome === '' || $descricao === '' || $categoria === '') {
        $erro = 'Preencha todos os campos obrigatórios.';
    } else {
        try {
            $stmt = $conexao->prepare(
                "UPDATE produtos
                 SET nome=:nome, descricao=:descricao, categoria=:categoria,
                     quantidade=:quantidade, preco=:preco, data_cadastro=:data_cadastro
                 WHERE id=:id"
            );
            $stmt->execute([
                ':nome'          => $nome,
                ':descricao'     => $descricao,
                ':categoria'     => $categoria,
                ':quantidade'    => $quantidade,
                ':preco'         => $preco,
                ':data_cadastro' => $data_cadastro,
                ':id'            => $id,
            ]);
            header('Location: index.php?msg=editado');
            exit;
        } catch (PDOException $e) {
            $erro = 'Erro ao atualizar: ' . $e->getMessage();
        }
    }
}

// Carrega dados atuais
$stmt = $conexao->prepare("SELECT * FROM produtos WHERE id = :id");
$stmt->execute([':id' => $id]);
$produto = $stmt->fetch();

if (!$produto) {
    header('Location: index.php?msg=erro');
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar Produto</title>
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
    <div class="card">
      <h2>Editar produto #<?= (int)$produto['id'] ?></h2>

      <?php if ($erro): ?>
        <div class="msg msg-erro"><?= htmlspecialchars($erro) ?></div>
      <?php endif; ?>

      <form method="post" action="editar.php" onsubmit="return validarFormulario(this)">
        <input type="hidden" name="id" value="<?= (int)$produto['id'] ?>">

        <div class="linha">
          <div class="full">
            <label>Nome do produto *</label>
            <input type="text" name="nome" maxlength="120" required
                   value="<?= htmlspecialchars($produto['nome']) ?>">
          </div>

          <div class="full">
            <label>Descrição *</label>
            <textarea name="descricao" required><?= htmlspecialchars($produto['descricao']) ?></textarea>
          </div>

          <div>
            <label>Categoria *</label>
            <input type="text" name="categoria" required
                   value="<?= htmlspecialchars($produto['categoria']) ?>">
          </div>

          <div>
            <label>Quantidade *</label>
            <input type="number" name="quantidade" min="0" required
                   value="<?= (int)$produto['quantidade'] ?>">
          </div>

          <div>
            <label>Preço (R$) *</label>
            <input type="number" name="preco" min="0" step="0.01" required
                   value="<?= htmlspecialchars($produto['preco']) ?>">
          </div>

          <div>
            <label>Data de cadastro *</label>
            <input type="date" name="data_cadastro" required
                   value="<?= htmlspecialchars($produto['data_cadastro']) ?>">
          </div>
        </div>

        <div class="botoes">
          <button type="submit" class="btn btn-success">Atualizar</button>
          <a href="index.php" class="btn btn-secondary">Cancelar</a>
        </div>
      </form>
    </div>
  </main>

  <script src="js/script.js"></script>
</body>
</html>
