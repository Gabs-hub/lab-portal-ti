<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /admin.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — Portal Corporativo TechCorp</title>
  <link rel="stylesheet" href="/shared/css/corporate.css">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Mono:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="shell">

  <!-- Sidebar -->
  <aside class="sidebar">
    <a href="/corporate/dashboard.php" class="sidebar-brand">
      <div class="s-icon"><i class="fas fa-shield-halved"></i></div>
      <span>InfraCorp</span>
    </a>
    <nav class="sidebar-nav">
      <a href="/corporate/dashboard.php" class="active"><i class="fas fa-gauge-high"></i> Dashboard</a>
      <a href="#"><i class="fas fa-server"></i> Servidores</a>
      <a href="#"><i class="fas fa-network-wired"></i> Redes</a>
      <a href="#"><i class="fas fa-file-lines"></i> Relatórios</a>
    </nav>
    <div class="sidebar-footer">
      <a href="/corporate/logout.php"><i class="fas fa-right-from-bracket"></i> Sair</a>
    </div>
  </aside>

  <!-- Main -->
  <div class="main-content">
    <header class="topbar">
      <div class="topbar-breadcrumb">
        <span>InfraCorp</span>
        <span class="sep">/</span>
        <span class="current">Dashboard</span>
      </div>
      <div class="topbar-user">
        <div class="avatar">A</div>
        <span>admin</span>
      </div>
    </header>

    <div class="page-wrap">
      <div class="stat-row">
        <div class="stat-card"><div class="stat-label">Chamados Abertos</div><div class="stat-val warn">2</div></div>
        <div class="stat-card"><div class="stat-label">Servidores Online</div><div class="stat-val green">2/2</div></div>
        <div class="stat-card"><div class="stat-label">Alertas Ativos</div><div class="stat-val red">1</div></div>
        <div class="stat-card"><div class="stat-label">Uptime Médio</div><div class="stat-val">99.4%</div></div>
      </div>

      <div class="tickets-table-wrap">
        <div class="t-header">
          <h3>Chamados — Ativos Monitorados</h3>
          <span style="font-size:.78rem;color:var(--dim)">2 chamados em aberto</span>
        </div>
        <table class="tbl">
          <thead>
            <tr>
              <th>#</th>
              <th>Ativo</th>
              <th>Solicitante</th>
              <th>Prioridade</th>
              <th>Status</th>
              <th></th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="bold">#4821</td>
              <td>Servidor Web — WEB-01</td>
              <td>João Almeida</td>
              <td><span class="priority-badge media">Média</span></td>
              <td><span class="badge badge-maintenance">Aguardando</span></td>
              <td><a href="/corporate/asset.php?id=1" style="color:var(--accent);font-size:.82rem;text-decoration:none;">Ver detalhes →</a></td>
            </tr>
            <tr>
              <td class="bold">#4798</td>
              <td>Servidor Telnet — TELNET-LEGACY</td>
              <td>Carlos Mendes</td>
              <td><span class="priority-badge alta">Alta</span></td>
              <td><span class="badge badge-offline">Pendente</span></td>
              <td><a href="/corporate/asset.php?id=2" style="color:var(--accent);font-size:.82rem;text-decoration:none;">Ver detalhes →</a></td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
</body>
</html>
