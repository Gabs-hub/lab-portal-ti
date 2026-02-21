<?php
$activeSection = 'resources';
$pageTitle     = 'Ferramentas Online — TechCorp';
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
    <div class="section-label">Produtividade</div>
    <h1>Ferramentas Online</h1>
    <p>Utilitários para facilitar o trabalho diário e aumentar a produtividade da equipe</p>
  </div>
</section>

<section class="section" style="padding-top:2rem;">
  <div class="container">
    <div class="resources-grid">
      <?php
      $tools = [
        ['fa-file-zipper',    'Conversor de Formatos',   'Converta documentos entre PDF, DOCX, XLSX e outros formatos com facilidade.'],
        ['fa-code',           'Editor de Código Online',  'Escreva, teste e compartilhe trechos de código diretamente no browser.'],
        ['fa-qrcode',         'Gerador de QR Code',       'Crie QR Codes personalizados para links, Wi-Fi, contatos e mais.'],
        ['fa-palette',        'Capturador de Cores',      'Identifique e copie códigos de cores HEX/RGB de qualquer imagem.'],
        ['fa-network-wired',  'Teste de Conectividade',   'Verifique latência, traceroute e disponibilidade de hosts na rede corporativa.'],
        ['fa-lock',           'Gerador de Senhas',        'Crie senhas fortes e seguras para contas corporativas e pessoais.'],
      ];
      foreach ($tools as [$icon, $title, $desc]): ?>
      <div class="resource-card" style="cursor:default;">
        <div class="rc-icon"><i class="fas <?= $icon ?>"></i></div>
        <h3><?= $title ?></h3>
        <p><?= $desc ?></p>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
</body></html>
