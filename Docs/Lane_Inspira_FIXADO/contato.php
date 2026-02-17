<?php
require_once __DIR__ . '/includes/functions.php';
include __DIR__ . '/includes/header.php';
?>

<main class="container">
  <section class="page-head">
    <h1>Contato</h1>
    <p class="muted">Mande sua mensagem, sugestão de post, ou pedido de parceria.</p>
  </section>

  <section class="note" style="max-width: 900px;">
    <h2>Formas de contato</h2>
    <p class="muted">Dica: para suporte mais rápido, inclua o link da página/produto e prints se for um problema no site.</p>

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:14px;">
      <div style="border:1px solid rgba(0,0,0,.10); padding:14px; border-radius:14px;">
        <h3 style="margin:0 0 6px;">E-mail</h3>
        <p style="margin:0;" class="muted">Envie para:</p>
        <p style="margin:6px 0 0;"><strong>contato@laneinspira.com</strong></p>
      </div>
      <div style="border:1px solid rgba(0,0,0,.10); padding:14px; border-radius:14px;">
        <h3 style="margin:0 0 6px;">Parcerias</h3>
        <p style="margin:0;" class="muted">Imprensa, marcas e collabs:</p>
        <p style="margin:6px 0 0;"><strong>parcerias@laneinspira.com</strong></p>
      </div>
    </div>

    <div style="margin-top:14px;">
      <a class="btn" href="/vitrine.php">Ver vitrine</a>
      <a class="btn btn-ghost" href="/blog.php">Ler blog</a>
    </div>

    <p class="muted" style="margin-top:14px;">(Se você ainda não tem esses e-mails configurados, pode trocar pelos seus endereços reais.)</p>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
