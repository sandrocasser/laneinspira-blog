<?php
// /public_html/admin/login.php
declare(strict_types=1);

session_start();

/*
  Cole seu hash aqui.
  Você pode gerar com o arquivo hash.php (abaixo) e depois apagar ele.
*/
$PASSWORD_HASH = '$2y$10$XcP9aaXP3uqWP9mwKaTUeeuVLVumqvG.4pAu0sMCGROkpggxkTPVq';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pass = (string)($_POST['password'] ?? '');

  if ($PASSWORD_HASH !== 'COLE_AQUI_SEU_HASH' && password_verify($pass, $PASSWORD_HASH)) {
    $_SESSION['li_admin_logged'] = true;
    header('Location: /admin/index.php');
    exit;
  } else {
    $error = 'Senha incorreta (ou hash não configurado).';
  }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login — Admin Lane Inspira</title>
  <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>

<main class="container" style="max-width:520px; padding-top:40px;">
  <section class="page-head">
    <h1>Admin — Lane Inspira</h1>
    <p class="muted">Acesso restrito.</p>
  </section>

  <?php if ($error): ?>
    <div class="disclaimer" style="border-color:#f0d7d1;">
      <p style="margin:0; color:#8a4e3e; font-weight:600;"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    </div>
  <?php endif; ?>

  <form class="filters" method="post" action="/admin/login.php">
    <input class="input" type="password" name="password" placeholder="Senha do admin" required>
    <button class="btn" type="submit">Entrar</button>
    <a class="btn btn-ghost" href="/">Voltar ao site</a>
  </form>

  <p class="muted small" style="margin-top:12px;">
    Dica: use uma senha forte e não compartilhe.
  </p>
</main>

</body>
</html>
