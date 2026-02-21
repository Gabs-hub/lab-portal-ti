<?php
$activeSection = 'resources';
$pageTitle     = 'Eventos Corporativos — TechCorp';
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
    <div class="section-label">Agenda</div>
    <h1>Eventos Corporativos</h1>
    <p>Participe de eventos exclusivos para networking, aprendizado e desenvolvimento profissional</p>
  </div>
</section>

<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="cards-grid">
      <?php
      $events = [
        ['Webinar', 'Segurança Defensiva em 2026',   'Palestra com o time de segurança abordando as principais ameaças e como se proteger.', '20 Fev 2026 · 14h'],
        ['Workshop','Introdução ao Azure AD',         'Hands-on de 3h sobre gerenciamento de identidades na nuvem Microsoft.',               '25 Fev 2026 · 9h'],
        ['Meetup',  'Tech Talk — IA no ambiente TI', 'Discussão aberta sobre o uso de inteligência artificial em operações de TI.',          '04 Mar 2026 · 18h'],
        ['Curso',   'ITIL 4 Foundation',              'Preparatório para certificação ITIL 4 com instrutores credenciados.',                  '10 Mar 2026 · 8h'],
        ['Hackathon','HackTechCorp 2026',             'Competição interna de soluções tecnológicas com premiação para os melhores projetos.', '22 Mar 2026'],
        ['Palestra','Zero Trust Architecture',        'Conceitos e implementação prática de uma arquitetura Zero Trust na nossa rede.',       '01 Abr 2026 · 15h'],
      ];
      foreach ($events as [$tag, $title, $desc, $date]): ?>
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
</body></html>
