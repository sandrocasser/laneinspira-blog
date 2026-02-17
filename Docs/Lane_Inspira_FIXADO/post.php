<?php
require_once __DIR__ . '/includes/functions.php';

$postsPath = __DIR__ . '/data/posts.json';
$posts = li_read_json($postsPath);

$slug = trim((string)($_GET['slug'] ?? ''));
$post = null;
if ($slug !== '') {
  foreach ($posts as $p) {
    if ((string)($p['slug'] ?? '') === $slug) { $post = $p; break; }
  }
}

include __DIR__ . '/includes/header.php';
?>

<main class="container">
  <?php if (!$post): ?>
    <section class="page-head">
      <h1>Post não encontrado</h1>
      <p class="muted">Volte para o blog e escolha outro conteúdo.</p>
      <a class="btn" href="/blog.php">Ir para o blog</a>
    </section>
  <?php else:
    $title = (string)($post['titulo'] ?? '');
    $img = (string)($post['imagem'] ?? '');
    $summary = (string)($post['resumo'] ?? '');
    $category = (string)($post['categoria'] ?? '');
    $date = (string)($post['data'] ?? '');
    $content = isset($post['conteudo']) && is_array($post['conteudo']) ? $post['conteudo'] : [];
  ?>

  <article class="product" style="grid-template-columns: 1fr;">
    <div class="product-media" style="max-width: 920px;">
      <img loading="lazy" src="<?= li_h($img) ?>" alt="<?= li_h($title) ?>" onerror="this.onerror=null;this.src='/assets/img/placeholder-blog.jpg';">
      <div class="product-badges">
        <span class="badge"><?= li_h($category) ?></span>
        <?php if ($date): ?><span class="pill pill-soft"><?= li_h($date) ?></span><?php endif; ?>
      </div>
    </div>

    <div class="product-info" style="max-width: 920px;">
      <h1><?= li_h($title) ?></h1>
      <?php if ($summary): ?><p class="lead"><?= li_h($summary) ?></p><?php endif; ?>

      <div class="note" style="margin-top:14px;">
        <?php if (count($content) === 0): ?>
          <p class="muted">Conteúdo em edição.</p>
        <?php else: ?>
          <?php foreach ($content as $block):
            $type = (string)($block['type'] ?? 'p');
            $text = (string)($block['text'] ?? '');
            if ($text === '') continue;
            if ($type === 'h2'): ?>
              <h2><?= li_h($text) ?></h2>
            <?php elseif ($type === 'li'): ?>
              <ul><li><?= li_h($text) ?></li></ul>
            <?php else: ?>
              <p><?= li_h($text) ?></p>
            <?php endif;
          endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="back" style="margin-top: 16px;">
        <a class="btn btn-ghost" href="/blog.php">← Voltar para o blog</a>
      </div>

      <section class="disclaimer" style="margin-top:18px;">
        <p class="muted">Transparência: alguns links podem ser de afiliados. Ao comprar por eles, você ajuda o Lane Inspira sem custo extra.</p>
      </section>
    </div>
  </article>

  <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
