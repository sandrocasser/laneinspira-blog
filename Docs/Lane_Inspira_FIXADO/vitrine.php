<?php
require_once __DIR__ . '/includes/functions.php';

$productsPath = __DIR__ . '/data/products.json';
$all = li_read_json($productsPath);

$cats = li_unique_values($all, 'categoria');
$ambs = li_unique_values($all, 'ambiente');

$q = [
  'q' => $_GET['q'] ?? '',
  'cat' => $_GET['cat'] ?? '',
  'amb' => $_GET['amb'] ?? '',
  'store' => $_GET['store'] ?? '',
  'featured' => $_GET['featured'] ?? '',
  'sort' => $_GET['sort'] ?? 'recent',
];

$list = li_filter_products($all, $q);
$list = li_sort_products($list, (string)$q['sort']);

include __DIR__ . '/includes/header.php';
?>

<main class="container">
  <section class="page-head">
    <h1>Vitrine Lane Inspira</h1>
    <p class="muted">Achadinhos para casa, organização e decoração. Sem preço fixo: você confere direto na loja.</p>
  </section>

  <form class="filters" method="get" action="/vitrine.php">
    <input class="input" type="search" name="q" placeholder="Buscar (ex.: organização, cozinha, infantil...)" value="<?= li_h((string)$q['q']) ?>">

    <select class="select" name="cat">
      <option value="">Categoria</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= li_h($c) ?>" <?= $q['cat'] === $c ? 'selected' : '' ?>><?= li_h($c) ?></option>
      <?php endforeach; ?>
    </select>

    <select class="select" name="amb">
      <option value="">Ambiente</option>
      <?php foreach ($ambs as $a): ?>
        <option value="<?= li_h($a) ?>" <?= $q['amb'] === $a ? 'selected' : '' ?>><?= li_h($a) ?></option>
      <?php endforeach; ?>
    </select>

    <select class="select" name="store">
      <option value="">Loja</option>
      <option value="shopee" <?= strtolower((string)$q['store']) === 'shopee' ? 'selected' : '' ?>>Shopee</option>
      <option value="mercadolivre" <?= strtolower((string)$q['store']) === 'mercadolivre' ? 'selected' : '' ?>>Mercado Livre</option>
      <option value="amazon" <?= strtolower((string)$q['store']) === 'amazon' ? 'selected' : '' ?>>Amazon</option>
    </select>

    <select class="select" name="sort">
      <option value="recent" <?= $q['sort'] === 'recent' ? 'selected' : '' ?>>Mais recentes</option>
      <option value="featured" <?= $q['sort'] === 'featured' ? 'selected' : '' ?>>Destaques</option>
      <option value="az" <?= $q['sort'] === 'az' ? 'selected' : '' ?>>A → Z</option>
      <option value="za" <?= $q['sort'] === 'za' ? 'selected' : '' ?>>Z → A</option>
    </select>

    <label class="check">
	 <input type="checkbox" name="featured" value="1" <?= $q['featured'] === '1' ? 'checked' : '' ?>>
	 <span>Só destaques</span>
	</label>


    <button class="btn" type="submit">Filtrar</button>
    <a class="btn btn-ghost" href="/vitrine.php">Limpar</a>
  </form>

  <section class="grid">
    <?php if (count($list) === 0): ?>
      <div class="empty">
        <h2>Nenhum item encontrado</h2>
        <p class="muted">Tente remover filtros ou buscar por outra palavra.</p>
      </div>
    <?php else: ?>
      <?php foreach ($list as $p): 
        $slug = (string)($p['slug'] ?? '');
        $title = (string)($p['titulo'] ?? '');
        $img = (string)($p['imagem'] ?? '');
        $cat = (string)($p['categoria'] ?? '');
        $amb = (string)($p['ambiente'] ?? '');
        $store = (string)($p['loja'] ?? '');
        $summary = (string)($p['resumo_curto'] ?? '');
      ?>
        <article class="card">
          <a class="card-img" href="/produto.php?slug=<?= li_h($slug) ?>" aria-label="<?= li_h($title) ?>">
            <img loading="lazy"
                src="<?= li_h($img) ?>"
                alt="<?= li_h($title) ?>"
                onerror="this.onerror=null;this.src='/assets/img/placeholder-product.jpg';">

            <span class="<?= li_h(li_store_badge_class($store)) ?>"><?= li_h(li_store_label($store)) ?></span>
          </a>

          <div class="card-body">
            <div class="meta">
              <span class="pill"><?= li_h($cat) ?></span>
              <span class="pill pill-soft"><?= li_h($amb) ?></span>
            </div>

            <h3 class="card-title">
              <a href="/produto.php?slug=<?= li_h($slug) ?>"><?= li_h($title) ?></a>
            </h3>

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

  <section class="disclaimer">
    <p class="muted">
      Transparência: alguns links podem ser de afiliados. Ao comprar por eles, você pode ajudar o Lane Inspira sem custo extra.
      <a href="/afiliados.php">Saiba mais</a>.
    </p>
  </section>
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
