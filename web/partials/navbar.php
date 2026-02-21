<?php
// partials/navbar.php — include from public pages
// Usage: include __DIR__ . '/../partials/navbar.php';
// Pass $activeSection (string) before including to highlight a link
$active = $activeSection ?? '';
?>
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="/index.php" class="nav-brand">
      <div class="brand-icon"><i class="fas fa-shield-halved"></i></div>
      <span>TechCorp</span>
    </a>
    <ul class="nav-links" id="nav-links">
      <li><a href="/index.php#home"       <?= $active==='home'       ? 'class="active"':'' ?>>Início</a></li>
      <li><a href="/index.php#ticket"     <?= $active==='ticket'     ? 'class="active"':'' ?>>Chamados</a></li>
      <li><a href="/index.php#knowledge"  <?= $active==='knowledge'  ? 'class="active"':'' ?>>Conhecimento</a></li>
      <li><a href="/index.php#resources"  <?= $active==='resources'  ? 'class="active"':'' ?>>Recursos</a></li>

    </ul>
    <button class="hamburger" id="hamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</nav>
