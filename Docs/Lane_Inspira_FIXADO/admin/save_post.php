<?php
require_once '../includes/functions.php';

$path = '../data/posts.json';
$data = li_read_json($path);

/* BACKUP */
copy($path, $path . '.bak_' . date('Ymd_His'));

$titulo = trim($_POST['titulo'] ?? '');
$slug = li_slug($titulo);

foreach ($data as $p) {
  if ($p['slug'] === $slug) {
    die('Post já existe.');
  }
}

$data[] = [
  "id" => uniqid('post-'),
  "titulo" => $titulo,
  "slug" => $slug,
  "categoria" => $_POST['categoria'],
  "tags" => [],
  "imagem" => $_POST['imagem'],
  "resumo" => $_POST['resumo'],
  "conteudo" => [
    ["type" => "p", "text" => $_POST['conteudo']]
  ],
  "data" => date('Y-m-d')
];

file_put_contents($path, json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
header('Location: posts.php?ok=1');
