<?php
// /public_html/admin/logout.php
declare(strict_types=1);

session_start();
session_destroy();

header('Location: /admin/login.php');
exit;
