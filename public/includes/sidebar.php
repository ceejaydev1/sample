<?php
// file => [label, svg inner markup]
$nav = [
  'index.php' => ['Dashboard',
    '<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>'],
  'projects.php' => ['Projects',
    '<rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/>'],
  'files.php' => ['Files',
    '<path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/>'],
  'documents.php' => ['Documents',
    '<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>'],
  'online_forms.php' => ['Online Forms',
    '<path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/>'],
  'material_inventory.php' => ['Material Inventory',
    '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/>'],
];
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-brand">
    <span class="brand-logo"><?= e(strtoupper(substr(APP_NAME, 0, 1))) ?></span>
    <span class="label brand-name"><?= e(APP_NAME) ?></span>
  </div>

  <nav>
    <?php foreach ($nav as $file => [$label, $icon]): ?>
      <a href="<?= $file ?>" class="<?= ($active === $file) ? 'active' : '' ?>" title="<?= $label ?>">
        <span class="icon"><svg viewBox="0 0 24 24"><?= $icon ?></svg></span>
        <span class="label"><?= $label ?></span>
      </a>
    <?php endforeach; ?>
  </nav>

  <div class="sidebar-bottom">
    <p class="sidebar-note">Offline records are stored on the device and sync when connected.</p>
  </div>
</aside>

<div class="main-col">
  <div class="topbar">
    <button type="button" id="sidebarToggle" class="toggle-btn" aria-label="Toggle sidebar" title="Toggle sidebar">
      <svg viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
    </button>
    <a href="logout.php" class="logout-btn">
      <svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
      <span class="logout-text">Logout</span>
    </a>
  </div>
  <main class="content">