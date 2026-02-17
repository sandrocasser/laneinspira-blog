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

$path = __DIR__ . '/../data/posts.json';
$posts = li_read_json($path);

$success = '';
$error = '';

function li_write_json_with_backup_posts(string $path, array $data): bool {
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
      $posts = array_values(array_filter($posts, fn($p) => (string)($p['id'] ?? '') !== $id));
      if (li_write_json_with_backup_posts($path, $posts)) $success = 'Post excluído.';
      else $error = 'Falha ao salvar posts.json.';
    }
  }

  if ($action === 'create') {
    $titulo = trim((string)($_POST['titulo'] ?? ''));
    $categoria = trim((string)($_POST['categoria'] ?? ''));
    $imagem = trim((string)($_POST['imagem'] ?? ''));
    $resumo = trim((string)($_POST['resumo'] ?? ''));
    $conteudo = trim((string)($_POST['conteudo'] ?? ''));

    if ($titulo === '' || $conteudo === '') {
      $error = 'Preencha pelo menos: Título e Conteúdo.';
    } else {
      $slug = li_slug($titulo);

      // evita duplicar: se slug já existe, atualiza
      $foundIndex = null;
      foreach ($posts as $i => $p) {
        if ((string)($p['slug'] ?? '') === $slug) { $foundIndex = $i; break; }
      }

      $item = [
        'id' => $foundIndex !== null ? ($posts[$foundIndex]['id'] ?? uniqid('post-')) : uniqid('post-'),
        'titulo' => $titulo,
        'slug' => $slug,
        'categoria' => $categoria,
        'tags' => $foundIndex !== null && isset($posts[$foundIndex]['tags']) && is_array($posts[$foundIndex]['tags']) ? $posts[$foundIndex]['tags'] : [],
        'imagem' => $imagem !== '' ? $imagem : '/assets/img/placeholder-blog.jpg',
        'resumo' => $resumo,
        'conteudo' => [
          ['type' => 'p', 'text' => $conteudo]
        ],
        'data' => date('Y-m-d'),
      ];

      if ($foundIndex !== null) $posts[$foundIndex] = $item;
      else array_unshift($posts, $item);

      if (li_write_json_with_backup_posts($path, $posts)) {
        $success = ($foundIndex !== null) ? 'Post atualizado (mesmo título/slug).' : 'Post cadastrado.';
      } else {
        $error = 'Falha ao salvar posts.json.';
      }
    }
  }
}

usort($posts, fn($a,$b) => strcmp((string)($b['data'] ?? ''), (string)($a['data'] ?? '')));
$cats = li_unique_values($posts, 'categoria');
?>
<!doctype html>
<html lang="pt-br" data-server-theme="<?= li_h($theme) ?>" data-server-accent="<?= li_h($accent) ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin — Posts | Lane Inspira</title>
  <link rel="stylesheet" href="/admin/admin.css">
  <script src="/admin/theme.js" defer></script>
</head>
<body>
  <div class="admin-wrap">
    <div class="admin-container">
      <h1 class="admin-title">Admin — Posts</h1>
      <p class="admin-subtitle">Conteúdo do blog (texto simples, pronto para evoluir depois).</p>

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
              <input id="titulo" name="titulo" required placeholder="Ex.: Como organizar a cozinha em 30 minutos">
            </div>

            <div class="form-row">
              <label for="categoria">Categoria</label>
              <input id="categoria" name="categoria" list="cats" placeholder="Ex.: Organização">
              <datalist id="cats">
                <?php foreach ($cats as $c): ?><option value="<?= li_h($c) ?>"><?php endforeach; ?>
              </datalist>
            </div>

            <div class="form-row full">
              <label for="imagem">Imagem (URL ou caminho)</label>
              <input id="imagem" name="imagem" placeholder="/assets/img/...jpg ou https://...">
            </div>

            <div class="form-row full">
              <label for="resumo">Resumo</label>
              <textarea id="resumo" name="resumo" placeholder="1–2 linhas que aparecem no card do blog..."></textarea>
            </div>

            <div class="form-row full">
              <label for="conteudo">Conteúdo</label>
              <textarea id="conteudo" name="conteudo" required placeholder="Escreva o texto do post aqui..."></textarea>
            </div>
          </div>

          <div class="actions">
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
              <a class="btn" href="/admin/index.php">← Voltar</a>
              <a class="btn" href="/admin/logout.php">Sair</a>
            </div>
            <button class="btn btn-primary btn-wide" type="submit">Salvar post</button>
          </div>
        </form>

        <hr style="border:0; height:1px; background:rgba(0,0,0,.12); margin:18px 0;">

        <h2 style="margin:0 0 10px;">Posts cadastrados</h2>
        <p style="margin-top:0; opacity:.85;">Total: <strong><?= count($posts) ?></strong></p>

        <div style="overflow:auto;">
          <table style="width:100%; border-collapse:collapse; border:1px solid rgba(0,0,0,.12); border-radius:14px; overflow:hidden;">
            <thead>
              <tr style="background:rgba(0,0,0,.05);">
                <th style="text-align:left; padding:12px 10px;">Post</th>
                <th style="text-align:left; padding:12px 10px;">Categoria</th>
                <th style="text-align:left; padding:12px 10px;">Data</th>
                <th style="text-align:left; padding:12px 10px; width:140px;">Ações</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($posts as $p):
                $id = (string)($p['id'] ?? '');
                $titulo = (string)($p['titulo'] ?? '');
                $cat = (string)($p['categoria'] ?? '');
                $slug = (string)($p['slug'] ?? '');
                $date = (string)($p['data'] ?? '');
              ?>
                <tr style="border-top:1px solid rgba(0,0,0,.10);">
                  <td style="padding:12px 10px;">
                    <strong><?= li_h($titulo) ?></strong><br>
                    <span style="font-size:12px; opacity:.85;">slug: <?= li_h($slug) ?></span>
                  </td>
                  <td style="padding:12px 10px;"><?= li_h($cat) ?></td>
                  <td style="padding:12px 10px; font-size:12px; opacity:.85;"><?= li_h($date) ?></td>
                  <td style="padding:12px 10px;">
                    <form method="post" action="" onsubmit="return confirm('Excluir este post?');" style="margin:0;">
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
