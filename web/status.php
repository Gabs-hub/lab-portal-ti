<?php
$activeSection = 'status';
$pageTitle     = 'Status dos Sistemas — TechCorp';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <link rel="stylesheet" href="/shared/css/portal.css">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include __DIR__ . '/partials/navbar.php'; ?>

<!-- ══ HERO ══ -->
<section class="page-hero">
  <div class="container">
    <div class="section-label">Monitoramento</div>
    <h1>Status dos Sistemas</h1>
    <p>Disponibilidade em tempo real de todos os serviços corporativos</p>

    <div class="status-hero-badges">
      <div class="status-hero-badge">
        <span class="dot dot-green"></span>
        Sistemas Online: 94%
      </div>
      <div class="status-hero-badge">
        <span class="dot dot-blue"></span>
        Atualizado: <span id="clock"><?= date('H:i:s') ?></span>
      </div>
      <a href="/admin.php" class="status-hero-badge" style="border-color:rgba(0,194,255,0.25);color:var(--accent);text-decoration:none;">
        <i class="fas fa-lock" style="font-size:.7rem"></i>
        Acesso Corporativo
      </a>
    </div>
  </div>
</section>

<!-- ══ STATUS GRID ══ -->
<section class="section" style="padding-top:2rem;">
  <div class="container">

    <?php
    $services = [
      ['ERP Principal',       'fa-server',       'online',      'Sistema de gestão empresarial',         'Uptime: 99.8%',  'Resposta: 45ms'],
      ['E-mail Corporativo',  'fa-envelope',     'online',      'Serviço de correio eletrônico',         'Uptime: 99.9%',  'Resposta: 12ms'],
      ['Storage Cloud',       'fa-cloud',        'maintenance', 'Armazenamento em nuvem',                'Manutenção prog.','Término: 14:00'],
      ['Rede Wi-Fi',          'fa-wifi',         'online',      'Rede sem fio corporativa',              'Uptime: 98.5%',  '150 Mbps'],
      ['Sistema de Impressão','fa-print',        'offline',     'Impressoras corporativas',              'Problema ident.','Suporte acionado'],
      ['Videochamadas',       'fa-video',        'online',      'Conferências e reuniões',               'Uptime: 99.7%',  'Qualidade: HD'],
      ['Antivírus',           'fa-shield-halved','online',      'Proteção antimalware corporativa',      'Atualizado',     'Varredura: 2h atrás'],
      ['Banco de Dados',      'fa-database',     'online',      'Bases de dados corporativas',           'Uptime: 99.95%', 'Backup: OK'],
    ];

    $labelMap = ['online'=>'Online','maintenance'=>'Manutenção','offline'=>'Indisponível'];
    $badgeMap = ['online'=>'badge-online','maintenance'=>'badge-maintenance','offline'=>'badge-offline'];
    ?>

    <div class="status-grid">
      <?php foreach ($services as [$name, $icon, $state, $desc, $m1, $m2]): ?>
      <div class="status-card status-<?= $state ?>">
        <div class="sc-top">
          <div class="sc-name">
            <i class="fas <?= $icon ?>"></i>
            <h3><?= $name ?></h3>
          </div>
          <span class="badge <?= $badgeMap[$state] ?>"><?= $labelMap[$state] ?></span>
        </div>
        <p class="sc-desc"><?= $desc ?></p>
        <div class="sc-meta"><span><?= $m1 ?></span><span><?= $m2 ?></span></div>
      </div>
      <?php endforeach; ?>
    </div>

    <!-- Legenda -->
    <div class="legend-box">
      <h3>Legenda</h3>
      <div class="legend-items">
        <div class="legend-item"><span class="badge badge-online">Online</span>      Sistema funcionando normalmente</div>
        <div class="legend-item"><span class="badge badge-maintenance">Manutenção</span> Em manutenção programada</div>
        <div class="legend-item"><span class="badge badge-offline">Indisponível</span>  Sistema com problemas</div>
      </div>
    </div>

    <!-- Histórico de Incidentes -->
    <div class="incidents-box">
      <h3>Histórico de Incidentes (últimos 30 dias)</h3>
      <div class="incident-list">
        <?php
        $incidents = [
          ['12/02/2026', 'Instabilidade na rede Wi-Fi',    'Problema resolvido em 45 minutos'],
          ['08/02/2026', 'Atualização do antivírus',       'Manutenção programada concluída com sucesso'],
          ['05/02/2026', 'Falha no backup automático',     'Problema resolvido em 30 minutos'],
        ];
        foreach ($incidents as [$date, $title, $desc]):
        ?>
        <div class="incident-item">
          <div class="incident-date"><?= $date ?></div>
          <div class="incident-info">
            <h4><?= $title ?></h4>
            <p><?= $desc ?></p>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>

<script>
setInterval(() => {
  const el = document.getElementById('clock');
  if (el) el.textContent = new Date().toLocaleTimeString('pt-BR');
}, 1000);
</script>
</body>
</html>
