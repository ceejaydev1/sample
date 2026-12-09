<?php
require_once __DIR__ . '/../auth.php';
require_login();
// each page sets: $page_title (e.g. 'DASHBOARD') and $active (e.g. 'index.php')
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($page_title) ?> - <?= APP_NAME ?></title>
<link rel="stylesheet" href="assets/style.css">
<?php require __DIR__ . '/pwa_head.php'; ?>
<script>
  // restore sidebar state before the page paints (prevents flicker)
  try { if (localStorage.getItem('sb') === '1') document.documentElement.classList.add('sb-collapsed'); } catch (e) {}
</script>
</head>
<body>
<div class="sidebar-overlay" id="sidebarOverlay"></div>
<div class="layout">