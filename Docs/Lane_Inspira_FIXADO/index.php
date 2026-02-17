<?php
require_once __DIR__ . '/includes/functions.php';

$productsPath = __DIR__ . '/data/products.json';
$postsPath = __DIR__ . '/data/posts.json';

$products = li_read_json($productsPath);
$posts = li_read_json($postsPath);

$featured = array_values(array_filter($products, fn($p) => !empty($p['destaque'])));
$featured = li_sort_products($featured, 'recent');
$featured = array_slice($featured, 0, 6);

usort($posts, fn($a,$b)=> strcmp((string)($b['data'] ?? ''), (string)($a['data'] ?? '')));
$latestPosts = array_slice($posts, 0, 3);

include __DIR__ . '/includes/header.php';
?>

<main class="container">
  <section class="hero" style="padding:26px 0 10px;">
    <h1 style="font-size:2.2rem; letter-spacing:-0.4px; margin:0 0 8px;">Casa bonita e organizada, sem complicação.</h1>
    <p class="muted" style="max-width:780px; font-size:1.05rem; line-height:1.6;">
      Ideias práticas, organização e achadinhos para deixar seu lar mais aconchegante e funcional.
      Aqui você encontra sugestões por ambiente e guias no blog.
    </p>
    <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:12px;">
      <a class="btn" href="/vitrine.php">Ver vitrine</a>
      <a class="btn btn-ghost" href="/blog.php">Ler blog</a>
    </div>
  </section>

  <section class="page-head" style="margin-top:18px;">
    <h2 style="margin:0 0 6px;">Destaques da vitrine</h2>
    <p class="muted" style="margin:0;">Seleção rápida para quem está montando casa nova ou reorganizando a rotina.</p>
  </section>

  <section class="grid">
    <?php if (count($featured) === 0): ?>
      <div class="empty">
        <h3>Nenhum destaque ainda</h3>
        <p class="muted">Acesse a vitrine para ver todos os produtos.</p>
        <a class="btn" href="/vitrine.php">Ir para vitrine</a>
      </div>
    <?php else: ?>
      <?php foreach ($featured as $p):
        $slug = (string)($p['slug'] ?? '');
        $title = (string)($p['titulo'] ?? '');
        $img = (string)($p['imagem'] ?? '');
        $store = (string)($p['loja'] ?? '');
        $summary = (string)($p['resumo_curto'] ?? '');
        $cat = (string)($p['categoria'] ?? '');
        $amb = (string)($p['ambiente'] ?? '');
      ?>
      <article class="card">
        <a class="card-img" href="/produto.php?slug=<?= li_h($slug) ?>" aria-label="<?= li_h($title) ?>">
          <img loading="lazy" src="<?= li_h($img) ?>" alt="<?= li_h($title) ?>" onerror="this.onerror=null;this.src='/assets/img/placeholder-product.jpg';">
          <span class="<?= li_h(li_store_badge_class($store)) ?>"><?= li_h(li_store_label($store)) ?></span>
        </a>
        <div class="card-body">
          <div class="meta">
            <span class="pill"><?= li_h($cat) ?></span>
            <span class="pill pill-soft"><?= li_h($amb) ?></span>
          </div>
          <h3 class="card-title"><a href="/produto.php?slug=<?= li_h($slug) ?>"><?= li_h($title) ?></a></h3>
          <p class="card-text"><?= li_h($summary) ?></p>
          <div class="card-actions">
            <a class="btn" href="/produto.php?slug=<?= li_h($slug) ?>">Ver detalhes</a>
            <span class="price muted">Ver preço na loja</span>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <section class="page-head" style="margin-top:18px;">
    <h2 style="margin:0 0 6px;">Últimos posts</h2>
    <p class="muted" style="margin:0;">Guias rápidos e objetivos para aplicar hoje.</p>
  </section>

  <section class="grid">
    <?php if (count($latestPosts) === 0): ?>
      <div class="empty">
        <h3>Nenhum post publicado ainda</h3>
        <p class="muted">Em breve teremos conteúdos novos.</p>
      </div>
    <?php else: ?>
      <?php foreach ($latestPosts as $p):
        $slug = (string)($p['slug'] ?? '');
        $title = (string)($p['titulo'] ?? '');
        $img = (string)($p['imagem'] ?? '');
        $summary = (string)($p['resumo'] ?? '');
        $category = (string)($p['categoria'] ?? '');
      ?>
        <article class="card">
          <a class="card-img" href="/post.php?slug=<?= li_h($slug) ?>" aria-label="<?= li_h($title) ?>">
            <img loading="lazy" src="<?= li_h($img) ?>" alt="<?= li_h($title) ?>" onerror="this.onerror=null;this.src='/assets/img/placeholder-blog.jpg';">
            <span class="badge"><?= li_h($category) ?></span>
          </a>
          <div class="card-body">
            <h3 class="card-title"><a href="/post.php?slug=<?= li_h($slug) ?>"><?= li_h($title) ?></a></h3>
            <p class="card-text"><?= li_h($summary) ?></p>
            <div class="card-actions">
              <a class="btn" href="/post.php?slug=<?= li_h($slug) ?>">Ler post</a>
              <span class="price muted">Dicas práticas</span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </section>

  <section class="disclaimer" style="margin-top:18px;">
    <p class="muted">
      Transparência: alguns links podem ser de afiliados. Ao comprar por eles, você ajuda o Lane Inspira sem custo extra.
      <a href="/afiliados.php">Saiba mais</a>.
    </p>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
