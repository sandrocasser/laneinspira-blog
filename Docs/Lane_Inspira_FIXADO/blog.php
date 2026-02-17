<?php
require_once __DIR__ . '/includes/functions.php';

$postsPath = __DIR__ . '/data/posts.json';
$posts = li_read_json($postsPath);

$q = trim((string)($_GET['q'] ?? ''));
$cat = trim((string)($_GET['cat'] ?? ''));

$cats = li_unique_values($posts, 'categoria');

$filtered = [];
foreach ($posts as $p) {
  $title = (string)($p['titulo'] ?? '');
  $summary = (string)($p['resumo'] ?? '');
  $tags = isset($p['tags']) && is_array($p['tags']) ? implode(' ', $p['tags']) : '';

  if ($cat !== '' && (string)($p['categoria'] ?? '') !== $cat) continue;

  if ($q !== '') {
    $hay = mb_strtolower($title.' '.$summary.' '.$tags, 'UTF-8');
    $needle = mb_strtolower($q, 'UTF-8');
    if (mb_strpos($hay, $needle) === false) continue;
  }

  $filtered[] = $p;
}

usort($filtered, fn($a, $b) => strcmp((string)($b['data'] ?? ''), (string)($a['data'] ?? '')));

include __DIR__ . '/includes/header.php';
?>

<main class="container">
  <section class="page-head">
    <h1>Blog Lane Inspira</h1>
    <p class="muted">Ideias práticas e guias completos para deixar sua casa mais bonita, organizada e funcional.</p>
  </section>

  <form class="filters" method="get" action="/blog.php">
    <input class="input" type="search" name="q" placeholder="Buscar no blog (ex.: casa nova, organização...)" value="<?= li_h($q) ?>">
    <select class="select" name="cat">
      <option value="">Categoria</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= li_h($c) ?>" <?= $cat === $c ? 'selected' : '' ?>><?= li_h($c) ?></option>
      <?php endforeach; ?>
    </select>

    <button class="btn" type="submit">Filtrar</button>
    <a class="btn btn-ghost" href="/blog.php">Limpar</a>
  </form>

  <section class="grid">
    <?php if (count($filtered) === 0): ?>
      <div class="empty">
        <h2>Nenhum post encontrado</h2>
        <p class="muted">Tente outro termo ou remova os filtros.</p>
      </div>
    <?php else: ?>
      <?php foreach ($filtered as $p):
        $slug = (string)($p['slug'] ?? '');
        $title = (string)($p['titulo'] ?? '');
        $img = (string)($p['imagem'] ?? '');
        $summary = (string)($p['resumo'] ?? '');
        $category = (string)($p['categoria'] ?? '');
      ?>
        <article class="card">
          <a class="card-img" href="/post.php?slug=<?= li_h($slug) ?>" aria-label="<?= li_h($title) ?>">
            <img loading="lazy"
                src="<?= li_h($img) ?>"
                alt="<?= li_h($title) ?>"
                onerror="this.onerror=null;this.src='/assets/img/placeholder-blog.jpg';">

            <span class="badge"><?= li_h($category) ?></span>
          </a>

          <div class="card-body">
            <h3 class="card-title">
              <a href="/post.php?slug=<?= li_h($slug) ?>"><?= li_h($title) ?></a>
            </h3>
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
</main>

<?php include __DIR__ . '/includes/footer.php'; ?>
