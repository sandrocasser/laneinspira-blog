<?php
// /public_html/admin/auth.php
declare(strict_types=1);

session_start();

function li_require_login(): void {
  if (empty($_SESSION['li_admin_logged'])) {
    header('Location: /admin/login.php');
    exit;
  }
}
