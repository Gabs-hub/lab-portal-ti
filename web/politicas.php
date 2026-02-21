<?php
$activeSection = 'resources';
$pageTitle     = 'Políticas e Procedimentos — TechCorp';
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
    <div class="section-label">Governança</div>
    <h1>Políticas e Procedimentos</h1>
    <p>Normas, políticas de TI e documentos oficiais da TechCorp</p>
  </div>
</section>

<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="cards-grid">
      <?php
      $docs = [
        ['Política', 'Política de Segurança da Informação', 'Diretrizes gerais sobre proteção de dados, senhas e uso aceitável dos sistemas corporativos.', 'Rev. Jan 2026'],
        ['Política', 'Política de Uso de Dispositivos',     'Regras para uso de computadores, celulares e dispositivos pessoais (BYOD) na rede corporativa.', 'Rev. Dez 2025'],
        ['Procedimento', 'Gestão de Acessos e Identidades', 'Processo de criação, alteração e revogação de acessos a sistemas corporativos.',              'Rev. Nov 2025'],
        ['Política', 'Política de Backup e Recuperação',    'Frequência, destinos e testes de restore para garantir a integridade dos dados.',             'Rev. Out 2025'],
        ['Procedimento', 'Resposta a Incidentes de Segurança', 'Passos para identificação, contenção e notificação em caso de incidente de segurança.',    'Rev. Set 2025'],
        ['Norma', 'Norma de Classificação de Dados',        'Classificação de dados em público, interno, confidencial e restrito com controles associados.', 'Rev. Ago 2025'],
      ];
      foreach ($docs as [$tag, $title, $desc, $rev]): ?>
      <div class="card">
        <div class="card-body">
          <span class="card-tag"><?= $tag ?></span>
          <h3><?= $title ?></h3>
          <p><?= $desc ?></p>
          <div class="card-meta"><i class="fas fa-rotate"></i><?= $rev ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body></html>
