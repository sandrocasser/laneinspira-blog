<?php
require_once __DIR__ . '/includes/functions.php';

$postsPath = __DIR__ . '/data/posts.json';
$productsPath = __DIR__ . '/data/products.json';

$posts = li_read_json($postsPath);
$products = li_read_json($productsPath);

$slug = trim((string)($_GET['slug'] ?? ''));
$post = null;

foreach ($posts as $p) {
  if ((string)($p['slug'] ?? '') === $slug) { $post = $p; break; }
}

function li_find_related_products(array $products, array $tags, string $category, int $limit = 6): array {
  $tagsLower = array_map(fn($t)=>mb_strtolower((string)$t,'UTF-8'), $tags);

  $scored = [];
  foreach ($products as $prod) {
    $score = 0;
    $pCat = (string)($prod['categoria'] ?? '');
    $pTags = isset($prod['tags']) && is_array($prod['tags']) ? $prod['tags'] : [];

    if ($pCat === $category) $score += 2;

    foreach ($pTags as $t) {
      $tL = mb_strtolower((string)$t, 'UTF-8');
      if (in_array($tL, $tagsLower, true)) $score += 1;
    }

    if ($score > 0) $scored[] = ['score'=>$score, 'item'=>$prod];
  }

  usort($scored, fn($a,$b)=> $b['score'] <=> $a['score']);
  $out = [];
  foreach ($scored as $s) {
    $out[] = $s['item'];
    if (count($out) >= $limit) break;
  }
  return $out;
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
    $tags = isset($post['tags']) && is_array($post['tags']) ? $post['tags'] : [];
    $content = isset($post['conteudo']) && is_array($post['conteudo']) ? $post['conteudo'] : [];

    $related = li_find_related_products($products, $tags, $category, 6);
  ?>

  <article class="post">
    <div class="post-hero">
      <img loading="lazy" src="<?= li_h($img) ?>" alt="<?= li_h($title) ?>">
      <div class="post-hero-info">
        <span class="pill"><?= li_h($category) ?></span>
        <h1><?= li_h($title) ?></h1>
        <p class="lead"><?= li_h($summary) ?></p>
      </div>
    </div>

    <div class="post-body">
      <?php foreach ($content as $block):
        $type = (string)($block['type'] ?? 'p');
      ?>
        <?php if ($type === 'h2'): ?>
          <h2><?= li_h((string)$block['text']) ?></h2>
        <?php elseif ($type === 'p'): ?>
          <p><?= li_h((string)$block['text']) ?></p>
        <?php elseif ($type === 'ul' && isset($block['items']) && is_array($block['items'])): ?>
          <ul>
            <?php foreach ($block['items'] as $it): ?>
              <li><?= li_h((string)$it) ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
      <?php endforeach; ?>

      <div class="disclaimer">
        <p class="muted">
          Transparência: alguns links podem ser de afiliados. Ao comprar por eles, você ajuda o Lane Inspira sem custo extra.
          <a href="/afiliados.php">Saiba mais</a>.
        </p>
      </div>
    </div>
  </article>

  <?php if (count($related) > 0): ?>
    <section class="page-head" style="margin-top:18px;">
      <h2>Achadinhos que combinam com este post</h2>
      <p class="muted">Sugestões relacionadas ao tema para facilitar sua escolha.</p>
    </section>

    <section class="grid">
      <?php foreach ($related as $p):
        $pslug = (string)($p['slug'] ?? '');
        $ptitle = (string)($p['titulo'] ?? '');
        $pimg = (string)($p['imagem'] ?? '');
        $pstore = (string)($p['loja'] ?? '');
        $psummary = (string)($p['resumo_curto'] ?? '');
        $pcat = (string)($p['categoria'] ?? '');
        $pamb = (string)($p['ambiente'] ?? '');
      ?>
        <article class="card">
          <a class="card-img" href="/produto.php?slug=<?= li_h($pslug) ?>">
            <img loading="lazy" src="<?= li_h($pimg) ?>" alt="<?= li_h($ptitle) ?>">
            <span class="<?= li_h(li_store_badge_class($pstore)) ?>"><?= li_h(li_store_label($pstore)) ?></span>
          </a>
          <div class="card-body">
            <div class="meta">
              <span class="pill"><?= li_h($pcat) ?></span>
              <span class="pill pill-soft"><?= li_h($pamb) ?></span>
            </div>
            <h3 class="card-title"><a href="/produto.php?slug=<?= li_h($pslug) ?>"><?= li_h($ptitle) ?></a></h3>
            <p class="card-text"><?= li_h($psummary) ?></p>
            <div class="card-actions">
              <a class="btn" href="/produto.php?slug=<?= li_h($pslug) ?>">Ver detalhes</a>
              <span class="price muted">Ver preço na loja</span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </section>
  <?php endif; ?>

  <div style="margin: 20px 0 40px;">
    <a class="btn btn-ghost" href="/blog.php">← Voltar para o blog</a>
  </div>

  <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
