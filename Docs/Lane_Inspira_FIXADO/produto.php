<?php
require_once __DIR__ . '/includes/functions.php';

$productsPath = __DIR__ . '/data/products.json';
$all = li_read_json($productsPath);

$slug = trim((string)($_GET['slug'] ?? ''));
$item = $slug !== '' ? li_find_product_by_slug($all, $slug) : null;

include __DIR__ . '/includes/header.php';
?>

<main class="container">
  <?php if (!$item): ?>
    <section class="page-head">
      <h1>Produto não encontrado</h1>
      <p class="muted">Volte para a vitrine e escolha outro item.</p>
      <a class="btn" href="/vitrine.php">Ir para a vitrine</a>
    </section>
  <?php else: 
    $title = (string)($item['titulo'] ?? '');
    $img = (string)($item['imagem'] ?? '');
    $store = (string)($item['loja'] ?? '');
    $cat = (string)($item['categoria'] ?? '');
    $amb = (string)($item['ambiente'] ?? '');
    $summary = (string)($item['resumo_curto'] ?? '');
    $url = (string)($item['url_afiliado'] ?? '#');
    $tags = isset($item['tags']) && is_array($item['tags']) ? $item['tags'] : [];
  ?>

  <article class="product">
    <div class="product-media">
        <img loading="lazy"
            src="<?= li_h($img) ?>"
            alt="<?= li_h($title) ?>"
            onerror="this.onerror=null;this.src='/assets/img/placeholder-product.jpg';">

      <div class="product-badges">
        <span class="<?= li_h(li_store_badge_class($store)) ?>"><?= li_h(li_store_label($store)) ?></span>
        <span class="pill"><?= li_h($cat) ?></span>
        <span class="pill pill-soft"><?= li_h($amb) ?></span>
      </div>
    </div>

    <div class="product-info">
      <h1><?= li_h($title) ?></h1>
      <p class="lead"><?= li_h($summary) ?></p>

      <div class="product-cta">
        <a class="btn btn-big" href="<?= li_h($url) ?>" target="_blank" rel="nofollow sponsored noopener">
          Ver preço na <?= li_h(li_store_label($store)) ?>
        </a>
        <p class="muted small">Abrirá em nova aba. Link pode ser de afiliado.</p>
      </div>

      <?php if (count($tags) > 0): ?>
        <div class="tags">
          <?php foreach ($tags as $t): ?>
            <span class="tag">#<?= li_h((string)$t) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="note">
        <h2>Por que a gente gosta</h2>
        <ul>
          <li>Ajuda a deixar o ambiente mais funcional e bonito</li>
          <li>Serve para rotina real (sem complicação)</li>
          <li>Boa ideia para quem está montando casa nova ou organizando apê</li>
        </ul>

        <h2>Dica rápida</h2>
        <p class="muted">Antes de comprar, confira medidas e avaliações na loja para garantir que combina com seu espaço.</p>
      </div>

      <div class="back">
        <a class="btn btn-ghost" href="/vitrine.php">← Voltar para a vitrine</a>
      </div>
    </div>
  </article>

  <section class="disclaimer">
    <p class="muted">
      Transparência: podemos receber comissão por compras através de links de afiliado — sem custo extra para você.
      <a href="/afiliados.php">Entenda como funciona</a>.
    </p>
  </section>

  <?php endif; ?>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
