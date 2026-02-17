<?php
require_once '../includes/functions.php';

$path = '../data/products.json';
$data = li_read_json($path);

/* BACKUP */
copy($path, $path . '.bak_' . date('Ymd_His'));

$titulo = trim($_POST['titulo'] ?? '');
$slug = li_slug($titulo);

foreach ($data as $p) {
  if ($p['slug'] === $slug) {
    die('Produto já existe.');
  }
}

$data[] = [
  "id" => uniqid('li-'),
  "titulo" => $titulo,
  "slug" => $slug,
  "loja" => strtolower($_POST['loja']),
  "url_afiliado" => $_POST['url'],
  "imagem" => $_POST['imagem'],
  "preco" => "",
  "categoria" => $_POST['categoria'],
  "ambiente" => $_POST['ambiente'],
  "tags" => [],
  "resumo_curto" => $_POST['resumo'],
  "destaque" => isset($_POST['destaque']),
  "data_add" => date('Y-m-d')
];

file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
header('Location: products.php?ok=1');
