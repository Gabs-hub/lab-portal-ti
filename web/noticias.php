<?php
$activeSection = 'resources';
$pageTitle     = 'Notícias de TI — TechCorp';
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

<section class="page-hero">
  <div class="container">
    <div class="section-label">Tecnologia</div>
    <h1>Notícias de TI</h1>
    <p>Últimas novidades, tendências e atualizações do universo da tecnologia corporativa</p>
  </div>
</section>

<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="cards-grid">
      <?php
      $news = [
        ['Segurança', 'Novas diretrizes de senha corporativa',
          'A política de senhas foi atualizada exigindo mínimo de 12 caracteres, uso de caracteres especiais e renovação a cada 90 dias.',
          '14 Fev 2026'],
        ['Cloud', 'Migração para Azure concluída com sucesso',
          'O processo de migração dos servidores on-premise para a nuvem Azure foi finalizado, reduzindo custos em 32%.',
          '10 Fev 2026'],
        ['Ameaças', 'Alerta: campanha de phishing direcionada',
          'Nossa equipe identificou e-mails de phishing se passando pelo departamento de RH. Não clique em links suspeitos.',
          '07 Fev 2026'],
        ['Updates', 'Windows 11 — atualização obrigatória',
          'A partir de março, todos os workstations receberão atualização automática para o Windows 11 24H2.',
          '05 Fev 2026'],
        ['IA', 'TechCorp adota ferramentas de IA no suporte',
          'Novos assistentes de IA foram integrados ao fluxo de triagem de chamados, reduzindo o tempo médio de resolução.',
          '01 Fev 2026'],
        ['Infraestrutura', 'Expansão da rede Wi-Fi concluída',
          'Todos os andares do Bloco B agora contam com cobertura Wi-Fi 6E de alta velocidade.',
          '28 Jan 2026'],
      ];
      foreach ($news as [$tag, $title, $desc, $date]): ?>
      <div class="card">
        <div class="card-body">
          <span class="card-tag"><?= $tag ?></span>
          <h3><?= $title ?></h3>
          <p><?= $desc ?></p>
          <div class="card-meta"><i class="fas fa-calendar-days"></i><?= $date ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
