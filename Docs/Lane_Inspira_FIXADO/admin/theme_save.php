<?php
session_start();
header('Content-Type: application/json');

$data = json_decode(file_get_contents("php://input"), true);
if (!$data) {
  echo json_encode(["ok"=>false]);
  exit;
}

/*
  Se tiver login:
  $_SESSION['user'] = ['id'=>123, 'name'=>'Sandro'];
*/
if (isset($_SESSION['user']['id'])) {
  $file = __DIR__ . "/../data/user_theme_{$_SESSION['user']['id']}.json";
  $current = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
  $merged = array_merge($current ?: [], $data);
  file_put_contents($file, json_encode($merged, JSON_PRETTY_PRINT));
}

echo json_encode(["ok"=>true]);
