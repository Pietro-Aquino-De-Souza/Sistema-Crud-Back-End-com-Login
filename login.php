<?php
require_once __DIR__ . '/php/conexao.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Se já estiver logado, vai para a listagem
if (!empty($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$erro = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $senha   = $_POST['senha'] ?? '';

    if ($usuario === '' || $senha === '') {
        $erro = 'Informe usuário e senha.';
    } else {
        try {
            $stmt = $conexao->prepare("SELECT * FROM usuarios WHERE usuario = :u LIMIT 1");
            $stmt->execute([':u' => $usuario]);
            $u = $stmt->fetch();

            if ($u && password_verify($senha, $u['senha'])) {
                session_regenerate_id(true);
                $_SESSION['usuario_id']   = (int)$u['id'];
                $_SESSION['usuario_nome'] = $u['usuario'];
                header('Location: index.php');
                exit;
            } else {
                $erro = 'Usuário ou senha inválidos.';
            }
        } catch (PDOException $e) {
            $erro = 'Erro ao autenticar: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    .login-wrap { max-width: 380px; margin: 80px auto; }
    .login-wrap h2 { margin-top: 0; }
    .login-wrap label { display:block; margin-top: 12px; font-weight: 600; }
    .login-wrap input { width: 100%; padding: 10px; margin-top: 6px; box-sizing: border-box; }
    .login-wrap .botoes { margin-top: 20px; }
    .login-hint { margin-top: 14px; font-size: 13px; color: #666; text-align:center; }
  </style>
</head>
<body>
  <header>
    <h1>🔐 Acessar Sistema</h1>
  </header>

  <main>
    <div class="card login-wrap">
      <h2>Login</h2>

      <?php if ($erro): ?>
        <div class="msg msg-erro"><?= htmlspecialchars($erro) ?></div>
      <?php endif; ?>

      <form method="post" action="login.php">
        <label>Usuário</label>
        <input type="text" name="usuario" required autofocus
               value="<?= htmlspecialchars($_POST['usuario'] ?? '') ?>">

        <label>Senha</label>
        <input type="password" name="senha" required>

        <div class="botoes">
          <button type="submit" class="btn btn-success" style="width:100%;">Entrar</button>
        </div>
      </form>

      <p class="login-hint">Usuário padrão: <strong>admin</strong> / Senha: <strong>admin123</strong></p>
    </div>
  </main>
</body>
</html>
