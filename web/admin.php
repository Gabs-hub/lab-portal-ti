<?php
session_start();

if (isset($_SESSION['user'])) {
    header('Location: /corporate/dashboard.php');
    exit();
}



$erro = null;
if ($_POST) {
    if ($_POST['user'] === 'admin' && $_POST['pass'] === 'admin') {
        $_SESSION['user'] = 'admin';
        header('Location: /corporate/dashboard.php');
        exit();
    }
    $erro = 'Usuário ou senha inválidos.';
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Acesso Corporativo — TechCorp</title>
  <link rel="stylesheet" href="/shared/css/corporate.css">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Mono:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="login-page">
  <div class="login-card">
    <a href="/index.php" class="login-logo">
      <div class="l-icon"><i class="fas fa-shield-halved"></i></div>
      <span>Portal Corporativo</span>
    </a>
    <h2>Acesso à Infraestrutura</h2>
    <p class="sub">Restrito a colaboradores autorizados.</p>

    <?php if ($erro): ?>
    <div class="error-msg"><i class="fas fa-triangle-exclamation"></i><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST">
      <div class="field">
        <label for="user">Usuário</label>
        <input type="text" id="user" name="user" placeholder="usuario" required autofocus>
      </div>
      <div class="field">
        <label for="pass">Senha</label>
        <input type="password" id="pass" name="pass" placeholder="••••••••" required>
      </div>
      <button class="btn-login" type="submit">Entrar <i class="fas fa-arrow-right"></i></button>
    </form>
  </div>
</div>
</body>
</html>
