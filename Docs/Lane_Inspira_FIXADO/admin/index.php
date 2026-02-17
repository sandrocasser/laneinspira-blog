<?php
// /public_html/admin/index.php
require_once __DIR__ . '/auth.php';
li_require_login();

include __DIR__ . '/../includes/header.php';
?>

<main class="container">
  <section class="page-head">
    <h1>Admin — Lane Inspira</h1>
    <p class="muted">Gerencie produtos e posts sem mexer em arquivos.</p>

    <div style="margin-top:12px;">
      <a class="btn btn-ghost" href="/admin/logout.php">Sair</a>
      <a class="btn" href="/vitrine.php" style="margin-left:8px;">Ver vitrine</a>
      <a class="btn btn-ghost" href="/blog.php" style="margin-left:8px;">Ver blog</a>
    </div>
  </section>

  <div class="grid">
    <article class="card">
      <div class="card-body">
        <h3 style="margin:0 0 8px;">Produtos</h3>
        <p class="card-text">Cadastrar e organizar itens da vitrine.</p>
        <a class="btn" href="/admin/products.php">Gerenciar produtos</a>
      </div>
    </article>

    <article class="card">
      <div class="card-body">
        <h3 style="margin:0 0 8px;">Posts</h3>
        <p class="card-text">Criar conteúdos do blog.</p>
        <a class="btn" href="/admin/posts.php">Gerenciar posts</a>
      </div>
    </article>
  </div>

  <section class="disclaimer" style="margin-top:18px;">
    <p class="muted" style="margin:0;">
      Dica: mantenha seus arquivos <strong>products.json</strong> e <strong>posts.json</strong> sempre com backup.
      O sistema já cria backups automáticos a cada salvamento.
    </p>
  </section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
