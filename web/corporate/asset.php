<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: /admin.php');
    exit();
}

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$assets = [
  1 => [
    'title'    => 'Servidor Web — WEB-01',
    'ticket'   => '#4821',
    'subject'  => 'Solicitação de Reinicialização',
    'requester'=> 'João Almeida — Departamento Financeiro',
    'date'     => '10/02/2026 às 09:17',
    'priority' => 'media',
    'priority_label' => 'Média',
    'status'   => 'Aguardando execução',
    'img'      => 'server1.jpeg',
    'desc'     => 'O sistema interno de controle de ativos apresentou lentidão significativa desde o início do expediente. Usuários relataram demora no carregamento de relatórios e intermitência no acesso ao dashboard principal.',
    'extra'    => 'Após verificação preliminar, foi identificado possível consumo elevado de recursos no servidor WEB-01.',
    'action'   => 'Realizar reinicialização controlada do servidor fora do horário comercial para minimizar impacto operacional.',
  ],
  2 => [
    'title'    => 'Servidor Telnet — TELNET-LEGACY',
    'ticket'   => '#4798',
    'subject'  => 'Alerta de Segurança',
    'requester'=> 'Carlos Mendes — SysAdmin',
    'date'     => '09/02/2026 às 16:42',
    'priority' => 'alta',
    'priority_label' => 'Alta',
    'status'   => 'Pendente de análise — Equipe de Segurança',
    'img'      => 'server2.jpeg',
    'desc'     => 'Durante auditoria interna foi identificado que o serviço Telnet encontra-se ativo na versão 2.7 (vulnerável à CVE-2026-24061) no servidor TELNET-LEGACY. O serviço está exposto na rede interna respondendo na porta 23/TCP.',
    'extra'    => 'Considerando que o protocolo Telnet transmite credenciais em texto claro e trata-se de um serviço legado, recomenda-se mitigação imediata ou substituição por SSH.',
    'action'   => 'Atualizar serviço para versão segura, restringir acesso via firewall e remover exposição desnecessária da rede.',
  ],
];

$asset = $assets[$id] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $asset ? htmlspecialchars($asset['title']) : 'Ativo não encontrado' ?> — InfraCorp</title>
  <link rel="stylesheet" href="/shared/css/corporate.css">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=DM+Mono:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<div class="shell">

  <aside class="sidebar">
    <a href="/corporate/dashboard.php" class="sidebar-brand">
      <div class="s-icon"><i class="fas fa-shield-halved"></i></div>
      <span>InfraCorp</span>
    </a>
    <nav class="sidebar-nav">
      <a href="/corporate/dashboard.php"><i class="fas fa-gauge-high"></i> Dashboard</a>
      <a href="#" class="active"><i class="fas fa-server"></i> Servidores</a>
      <a href="#"><i class="fas fa-network-wired"></i> Redes</a>
      <a href="#"><i class="fas fa-file-lines"></i> Relatórios</a>
    </nav>
    <div class="sidebar-footer">
      <a href="/corporate/logout.php"><i class="fas fa-right-from-bracket"></i> Sair</a>
    </div>
  </aside>

  <div class="main-content">
    <header class="topbar">
      <div class="topbar-breadcrumb">
        <span>InfraCorp</span>
        <span class="sep">/</span>
        <a href="/corporate/dashboard.php" style="color:var(--dim);text-decoration:none;">Dashboard</a>
        <span class="sep">/</span>
        <span class="current"><?= $asset ? htmlspecialchars($asset['title']) : 'Não encontrado' ?></span>
      </div>
      <div class="topbar-user">
        <div class="avatar">A</div>
        <span>admin</span>
      </div>
    </header>

    <div class="page-wrap">
      <?php if (!$asset): ?>
        <div style="color:var(--dim);padding:2rem 0">
          <i class="fas fa-circle-xmark" style="color:var(--danger)"></i>
          Ativo <code>#<?= $id ?></code> não encontrado.
        </div>
      <?php else: ?>

      <div class="ticket-detail-wrap">

        <!-- Header do chamado -->
        <div class="ticket-header-card">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;">
            <h2 style="font-family:'Syne',sans-serif;font-size:1.3rem;font-weight:700;"><?= htmlspecialchars($asset['title']) ?></h2>
            <span class="badge <?= $asset['priority']==='alta'?'badge-offline':($asset['priority']==='media'?'badge-maintenance':'badge-online') ?>">
              <?= $asset['priority_label'] ?>
            </span>
          </div>
          <div style="font-size:.82rem;color:var(--dim);font-family:'DM Mono',monospace;margin-bottom:.75rem;">
            Chamado <?= $asset['ticket'] ?> &mdash; <?= htmlspecialchars($asset['subject']) ?>
          </div>
          <div class="ticket-meta-row">
            <div class="meta-pill"><i class="fas fa-user"></i><span><?= htmlspecialchars($asset['requester']) ?></span></div>
            <div class="meta-pill"><i class="fas fa-clock"></i><span><?= $asset['date'] ?></span></div>
            <div class="meta-pill"><i class="fas fa-circle-dot"></i><span><?= htmlspecialchars($asset['status']) ?></span></div>
          </div>
        </div>

        <!-- Imagem do servidor (LFI preservado) -->
        <div class="ticket-body-card">
          <h4>Foto do Ativo</h4>
          <img
            src="/corporate/image.php?img=<?= urlencode($asset['img']) ?>"
            alt="<?= htmlspecialchars($asset['title']) ?>"
            class="server-img"
          >
        </div>

        <!-- Descrição -->
        <div class="ticket-body-card">
          <h4>Descrição do Problema</h4>
          <p><?= htmlspecialchars($asset['desc']) ?></p>
          <br>
          <p><?= htmlspecialchars($asset['extra']) ?></p>
        </div>

        <!-- Ação -->
        <div class="ticket-body-card">
          <h4>Ação Recomendada</h4>
          <p><?= htmlspecialchars($asset['action']) ?></p>
        </div>

        <a href="/corporate/dashboard.php" class="btn-back">
          <i class="fas fa-arrow-left"></i> Voltar ao Dashboard
        </a>
      </div>

      <?php endif; ?>
    </div>
  </div>
</div>
</body>
</html>
