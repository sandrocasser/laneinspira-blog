<?php
declare(strict_types=1);

function li_read_json(string $path): array {
  if (!file_exists($path)) return [];
  $raw = file_get_contents($path);
  if ($raw === false) return [];
  $data = json_decode($raw, true);
  return is_array($data) ? $data : [];
}

function li_h(string $v): string {
  return htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function li_slug(string $v): string {
  $v = mb_strtolower(trim($v), 'UTF-8');
  $v = preg_replace('~[^\pL\d]+~u', '-', $v);
  $v = trim($v, '-');
  $v = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $v);
  $v = preg_replace('~[^-\w]+~', '', $v);
  return $v ?: 'item';
}

function li_unique_values(array $items, string $key): array {
  $vals = [];
  foreach ($items as $it) {
    if (!isset($it[$key])) continue;
    $vals[] = (string)$it[$key];
  }
  $vals = array_values(array_unique($vals));
  sort($vals);
  return $vals;
}

function li_store_label(string $store): string {
  $store = strtolower(trim($store));
  return match ($store) {
    'shopee' => 'Shopee',
    'mercadolivre' => 'Mercado Livre',
    'amazon' => 'Amazon',
    default => 'Loja',
  };
}

function li_store_badge_class(string $store): string {
  $store = strtolower(trim($store));
  return match ($store) {
    'shopee' => 'badge badge-shopee',
    'mercadolivre' => 'badge badge-ml',
    'amazon' => 'badge badge-amz',
    default => 'badge',
  };
}

function li_filter_products(array $products, array $q): array {
  $search = trim((string)($q['q'] ?? ''));
  $cat    = trim((string)($q['cat'] ?? ''));
  $amb    = trim((string)($q['amb'] ?? ''));
  $store  = trim((string)($q['store'] ?? ''));
  $onlyFeatured = (string)($q['featured'] ?? '') === '1';

  $out = [];
  foreach ($products as $p) {
    $title = (string)($p['titulo'] ?? '');
    $summary = (string)($p['resumo_curto'] ?? '');
    $tags = isset($p['tags']) && is_array($p['tags']) ? implode(' ', $p['tags']) : '';

    if ($onlyFeatured && empty($p['destaque'])) continue;
    if ($cat !== '' && (string)($p['categoria'] ?? '') !== $cat) continue;
    if ($amb !== '' && (string)($p['ambiente'] ?? '') !== $amb) continue;
    if ($store !== '' && strtolower((string)($p['loja'] ?? '')) !== strtolower($store)) continue;

    if ($search !== '') {
      $hay = mb_strtolower($title.' '.$summary.' '.$tags, 'UTF-8');
      $needle = mb_strtolower($search, 'UTF-8');
      if (mb_strpos($hay, $needle) === false) continue;
    }

    $out[] = $p;
  }
  return $out;
}

function li_sort_products(array $products, string $sort): array {
  $sort = $sort ?: 'recent';

  usort($products, function($a, $b) use ($sort) {
    $aTitle = (string)($a['titulo'] ?? '');
    $bTitle = (string)($b['titulo'] ?? '');
    $aDate = (string)($a['data_add'] ?? '1970-01-01');
    $bDate = (string)($b['data_add'] ?? '1970-01-01');
    $aFeat = !empty($a['destaque']) ? 1 : 0;
    $bFeat = !empty($b['destaque']) ? 1 : 0;

    return match ($sort) {
      'az' => strcasecmp($aTitle, $bTitle),
      'za' => strcasecmp($bTitle, $aTitle),
      'featured' => ($bFeat <=> $aFeat) ?: strcmp($bDate, $aDate),
      default => strcmp($bDate, $aDate), // recent
    };
  });

  return $products;
}

function li_find_product_by_slug(array $products, string $slug): ?array {
  foreach ($products as $p) {
    if ((string)($p['slug'] ?? '') === $slug) return $p;
  }
  return null;
}
