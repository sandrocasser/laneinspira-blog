<?php
declare(strict_types=1);

session_start();
if (file_exists(__DIR__ . '/auth.php')) { require __DIR__ . '/auth.php'; }
if (function_exists('li_require_login')) { li_require_login(); }

require_once __DIR__ . '/../includes/functions.php';

$theme = 'light';
$accent = 'terracota';
if (isset($_SESSION['user']['id'])) {
  $prefFile = __DIR__ . '/../data/user_theme_' . $_SESSION['user']['id'] . '.json';
  if (file_exists($prefFile)) {
    $pref = json_decode((string)file_get_contents($prefFile), true);
    if (is_array($pref)) {
      $theme = $pref['theme'] ?? $theme;
      $accent = $pref['accent'] ?? $accent;
    }
  }
}

$path = __DIR__ . '/../data/products.json';
$products = li_read_json($path);

$success = '';
$error = '';

function li_write_json_with_backup(string $path, array $data): bool {
  if (!file_exists(dirname($path))) @mkdir(dirname($path), 0755, true);
  if (file_exists($path)) @copy($path, $path . '.bak_' . date('Ymd_His'));
  $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
  if ($json === false) return false;
  return file_put_contents($path, $json) !== false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? 'create';

  if ($action === 'delete') {
    $id = trim((string)($_POST['id'] ?? ''));
    if ($id === '') {
      $error = 'ID inválido.';
    } else {
      $products = array_values(array_filter($products, fn($p) => (string)($p['id'] ?? '') !== $id));
      if (li_write_json_with_backup($path, $products)) $success = 'Produto excluído.';
      else $error = 'Falha ao salvar products.json.';
    }
  }

  if ($action === 'create') {
    $titulo = trim((string)($_POST['titulo'] ?? ''));
    $loja = strtolower(trim((string)($_POST['loja'] ?? 'shopee')));
    $url = trim((string)($_POST['url_afiliado'] ?? ''));
    $imagem = trim((string)($_POST['imagem'] ?? ''));
    $categoria = trim((string)($_POST['categoria'] ?? ''));
    $ambiente = trim((string)($_POST['ambiente'] ?? ''));
    $resumo = trim((string)($_POST['resumo_curto'] ?? ''));
    $destaque = isset($_POST['destaque']);

    if ($titulo === '' || $url === '') {
      $error = 'Preencha pelo menos: Título e URL afiliado.';
    } else {
      $slug = li_slug($titulo);

      // evita duplicar: se slug já existe, atualiza
      $foundIndex = null;
      foreach ($products as $i => $p) {
        if ((string)($p['slug'] ?? '') === $slug) { $foundIndex = $i; break; }
      }

      $item = [
        'id' => $foundIndex !== null ? ($products[$foundIndex]['id'] ?? uniqid('li-')) : uniqid('li-'),
        'titulo' => $titulo,
        'slug' => $slug,
        'loja' => $loja,
        'url_afiliado' => $url,
        'imagem' => $imagem !== '' ? $imagem : '/assets/img/placeholder-product.jpg',
        'preco' => '',
        'categoria' => $categoria,
        'ambiente' => $ambiente,
        'tags' => $foundIndex !== null && isset($products[$foundIndex]['tags']) && is_array($products[$foundIndex]['tags']) ? $products[$foundIndex]['tags'] : [],
        'resumo_curto' => $resumo,
        'destaque' => $destaque,
        'data_add' => date('Y-m-d'),
      ];

      if ($foundIndex !== null) $products[$foundIndex] = $item;
      else array_unshift($products, $item);

      if (li_write_json_with_backup($path, $products)) {
        $success = ($foundIndex !== null) ? 'Produto atualizado (mesmo título/slug).' : 'Produto cadastrado.';
      } else {
        $error = 'Falha ao salvar products.json.';
      }
    }
  }
}

// ordena para listar
$products = li_sort_products($products, 'recent');
?>
<!doctype html>
<html lang="pt-br" data-server-theme="<?= li_h($theme) ?>" data-server-accent="<?= li_h($accent) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin — Produtos | Lane Inspira</title>
  <link rel="stylesheet" href="/admin/admin.css">
  <script src="/admin/theme.js" defer></script>
</head>
<body>
  <div class="admin-wrap">
    <div class="admin-container">
      <h1 class="admin-title">Admin — Produtos</h1>
      <p class="admin-subtitle">Cadastro da vitrine (sem preço fixo: o usuário confere na loja).</p>

      <?php if ($success): ?>
        <div class="notice" style="border:1px solid rgba(16,185,129,.35); background: rgba(16,185,129,.06); color:inherit; font-weight:700; padding:12px 14px; border-radius:14px;">✅ <?= li_h($success) ?></div>
        <div style="height:12px"></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="notice" style="border:1px solid rgba(239,68,68,.35); background: rgba(239,68,68,.06); color:inherit; font-weight:700; padding:12px 14px; border-radius:14px;">❌ <?= li_h($error) ?></div>
        <div style="height:12px"></div>
      <?php endif; ?>

      <div class="admin-card">
        <div class="theme-bar">
          <button class="btn" type="button" onclick="setTheme('light')">☀ Claro</button>
          <button class="btn" type="button" onclick="setTheme('dark')">🌙 Escuro</button>
          <button class="btn" type="button" onclick="setAccent('terracota')">Terracota</button>
          <button class="btn" type="button" onclick="setAccent('oliva')">Oliva</button>
          <button class="btn" type="button" onclick="setAccent('petroleo')">Petróleo</button>
        </div>

        <form method="post" action="">
          <input type="hidden" name="action" value="create">

          <div class="form-grid">
            <div class="form-row">
              <label for="titulo">Título</label>
              <input id="titulo" name="titulo" required placeholder="Ex.: Potes herméticos para cozinha">
            </div>

            <div class="form-row">
              <label for="loja">Loja</label>
              <select id="loja" name="loja">
                <option value="shopee">Shopee</option>
                <option value="mercadolivre">Mercado Livre</option>
                <option value="amazon">Amazon</option>
              </select>
            </div>

            <div class="form-row full">
              <label for="url_afiliado">URL afiliado</label>
              <input id="url_afiliado" name="url_afiliado" required placeholder="https://...">
            </div>

            <div class="form-row full">
              <label for="imagem">Imagem (URL ou caminho)</label>
              <input id="imagem" name="imagem" placeholder="/assets/img/produtos/...jpg ou https://...">
            </div>

            <div class="form-row">
              <label for="categoria">Categoria</label>
              <input id="categoria" name="categoria" placeholder="Ex.: Organização">
            </div>

            <div class="form-row">
              <label for="ambiente">Ambiente</label>
              <input id="ambiente" name="ambiente" placeholder="Ex.: Cozinha">
            </div>

            <div class="form-row full">
              <label for="resumo_curto">Resumo curto</label>
              <textarea id="resumo_curto" name="resumo_curto" placeholder="1–2 linhas para a vitrine..."></textarea>
            </div>

            <div class="form-row full">
              <div style="display:flex; align-items:center; gap:10px; border:1px dashed rgba(0,0,0,.15); padding:10px 12px; border-radius:14px;">
                <input type="checkbox" id="destaque" name="destaque" style="width:18px; height:18px;">
                <label for="destaque" style="margin:0;">Destaque</label>
              </div>
            </div>
          </div>

          <div class="actions">
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
              <a class="btn" href="/admin/index.php">← Voltar</a>
              <a class="btn" href="/admin/logout.php">Sair</a>
            </div>
            <button class="btn btn-primary btn-wide" type="submit">Salvar produto</button>
          </div>
        </form>

        <hr style="border:0; height:1px; background:rgba(0,0,0,.12); margin:18px 0;">

        <h2 style="margin:0 0 10px;">Produtos cadastrados</h2>
        <p style="margin-top:0; opacity:.85;">Total: <strong><?= count($products) ?></strong></p>

        <div style="overflow:auto;">
          <table style="width:100%; border-collapse:collapse; border:1px solid rgba(0,0,0,.12); border-radius:14px; overflow:hidden;">
            <thead>
              <tr style="background:rgba(0,0,0,.05);">
                <th style="text-align:left; padding:12px 10px;">Produto</th>
                <th style="text-align:left; padding:12px 10px;">Ambiente</th>
                <th style="text-align:left; padding:12px 10px;">Loja</th>
                <th style="text-align:left; padding:12px 10px;">Destaque</th>
                <th style="text-align:left; padding:12px 10px; width:140px;">Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($products as $p):
                $id = (string)($p['id'] ?? '');
                $titulo = (string)($p['titulo'] ?? '');
                $amb = (string)($p['ambiente'] ?? '');
                $loja = (string)($p['loja'] ?? '');
                $slug = (string)($p['slug'] ?? '');
              ?>
                <tr style="border-top:1px solid rgba(0,0,0,.10);">
                  <td style="padding:12px 10px;">
                    <strong><?= li_h($titulo) ?></strong><br>
                    <span style="font-size:12px; opacity:.85;">slug: <?= li_h($slug) ?></span>
                  </td>
                  <td style="padding:12px 10px;"><?= li_h($amb) ?></td>
                  <td style="padding:12px 10px;"><?= li_h(li_store_label($loja)) ?></td>
                  <td style="padding:12px 10px;"><?= !empty($p['destaque']) ? 'Sim' : 'Não' ?></td>
                  <td style="padding:12px 10px;">
                    <form method="post" action="" onsubmit="return confirm('Excluir este produto?');" style="margin:0;">
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= li_h($id) ?>">
                      <button class="btn btn-danger" type="submit">Excluir</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <div style="margin-top:14px; border:1px solid rgba(0,0,0,.12); padding:12px 14px; border-radius:14px; opacity:.9;">
          Backup automático: a cada alteração, geramos um <strong>.bak_YYYYMMDD_HHMMSS</strong> em <code>/data</code>.
        </div>

      </div>
    </div>
  </div>
</body>
</html>
