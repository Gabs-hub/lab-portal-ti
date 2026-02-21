<?php
$activeSection = 'resources';
$pageTitle     = 'Treinamentos — TechCorp';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $pageTitle ?></title>
  <link rel="stylesheet" href="/shared/css/portal.css">
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>
<?php include __DIR__ . '/partials/navbar.php'; ?>

<section class="page-hero">
  <div class="container">
    <div class="section-label">Capacitação</div>
    <h1>Treinamentos</h1>
    <p>Cursos, certificações e capacitação profissional para colaboradores TechCorp</p>
  </div>
</section>

<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="cards-grid">
      <?php
      $courses = [
        ['Segurança', 'Security Awareness',           'Fundamentos de segurança da informação para todos os colaboradores. Obrigatório.',    '4h · Online'],
        ['Rede',      'Redes TCP/IP Fundamentals',    'Conceitos essenciais de redes para times de suporte e infraestrutura.',               '8h · Online'],
        ['Cloud',     'Azure Administrator (AZ-104)', 'Preparatório completo para a certificação Microsoft Azure Administrator.',            '40h · Online'],
        ['Linux',     'Linux para Administradores',   'Gerenciamento de servidores Linux, scripting bash e automação.',                     '20h · Híbrido'],
        ['ITSM',      'ServiceDesk Best Practices',   'Melhores práticas de atendimento e gestão de chamados de TI.',                       '6h · Online'],
        ['Python',    'Automação com Python',          'Scripts para automação de tarefas repetitivas em TI usando Python.',                 '16h · Online'],
      ];
      foreach ($courses as [$tag, $title, $desc, $meta]): ?>
      <div class="card">
        <div class="card-body">
          <span class="card-tag"><?= $tag ?></span>
          <h3><?= $title ?></h3>
          <p><?= $desc ?></p>
          <div class="card-meta"><i class="fas fa-clock"></i><?= $meta ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body></html>
