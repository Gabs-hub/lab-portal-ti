<?php
$activeSection = 'home';
$pageTitle     = 'Portal de Suporte Técnico — TechCorp';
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
<section id="home" class="hero">
  <div class="hero-grid"></div>
  <div class="container" style="position:relative;z-index:1">
    <div class="hero-eyebrow"><span class="dot"></span>Suporte TI · 24/7</div>
    <h1>Suporte técnico<br><span>rápido e confiável</span></h1>
    <p>Abra chamados, acesse nossa base de conhecimento e acompanhe o status dos sistemas corporativos em tempo real.</p>
    <div class="hero-actions">
      <a href="#ticket" class="btn-primary"><i class="fas fa-plus"></i> Abrir Chamado</a>
      <a href="#knowledge" class="btn-ghost"><i class="fas fa-book-open"></i> Base de Conhecimento</a>
    </div>
  </div>
</section>

<!-- ══ TICKET FORM ══ -->
<section id="ticket" class="ticket-section">
  <div class="container">
    <div class="ticket-wrap">

      <!-- Info lateral -->
      <div class="ticket-info">
        <div class="section-label">Suporte</div>
        <h2 class="section-title">Abrir novo chamado</h2>
        <p>Descreva seu problema e nossa equipe entrará em contato o mais breve possível.</p>

        <div class="info-item">
          <div class="info-icon"><i class="fas fa-bolt"></i></div>
          <div>
            <h4>Resposta Rápida</h4>
            <p>2h para urgentes, 4h para normais</p>
          </div>
        </div>
        <div class="info-item">
          <div class="info-icon"><i class="fas fa-headset"></i></div>
          <div>
            <h4>Suporte Especializado</h4>
            <p>Equipe certificada em infraestrutura</p>
          </div>
        </div>
        <div class="info-item">
          <div class="info-icon"><i class="fas fa-shield-halved"></i></div>
          <div>
            <h4>Dados Protegidos</h4>
            <p>Comunicação interna criptografada</p>
          </div>
        </div>
      </div>

      <!-- Formulário -->
      <div>
        <div class="form-card">
          <form method="post" id="ticket-form" action="">
            <div class="form-row">
              <div class="form-group">
                <label for="nome">Nome Completo *</label>
                <input type="text" id="nome" name="nome" placeholder="Ex: Maria Silva" required>
              </div>
              <div class="form-group">
                <label for="email">E-mail Corporativo *</label>
                <input type="email" id="email" name="email" placeholder="voce@techcorp.com" required>
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="departamento">Departamento *</label>
                <select id="departamento" name="departamento" required>
                  <option value="">Selecione</option>
                  <option>Tecnologia da Informação</option>
                  <option>Recursos Humanos</option>
                  <option>Financeiro</option>
                  <option>Vendas</option>
                  <option>Marketing</option>
                  <option>Operacional</option>
                  <option>Outros</option>
                </select>
              </div>
              <div class="form-group">
                <label for="prioridade">Prioridade *</label>
                <select id="prioridade" name="prioridade" required>
                  <option value="">Selecione</option>
                  <option value="baixa">Baixa — Problema menor</option>
                  <option value="media">Média — Afeta produtividade</option>
                  <option value="alta">Alta — Sistema crítico parado</option>
                  <option value="urgente">Urgente — Empresa parada</option>
                </select>
              </div>
            </div>
            <div class="form-group">
              <label for="categoria">Categoria *</label>
              <select id="categoria" name="categoria" required>
                <option value="">Selecione a categoria</option>
                <option>Hardware (Computador, Impressora…)</option>
                <option>Software (Programa não abre, erro…)</option>
                <option>Rede (Internet lenta, sem conexão)</option>
                <option>E-mail (Não envia / não recebe)</option>
                <option>Telefone / VoIP</option>
                <option>Sistema Operacional</option>
                <option>Segurança da Informação</option>
                <option>Problemas de Acesso / Login</option>
                <option>Outros</option>
              </select>
            </div>
            <div class="form-group">
              <label for="assunto">Assunto *</label>
              <input type="text" id="assunto" name="assunto" placeholder="Resuma o problema em poucas palavras" required>
            </div>
            <div class="form-group">
              <label for="descricao">Descrição detalhada *</label>
              <textarea id="descricao" name="descricao" rows="5"
                placeholder="O que estava fazendo quando ocorreu? Qual o erro exato? Já tentou alguma solução?" required></textarea>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="localizacao">Localização</label>
                <input type="text" id="localizacao" name="localizacao" placeholder="Sala, andar, prédio (opcional)">
              </div>
              <div class="form-group">
                <label for="telefone">Telefone para Contato</label>
                <input type="tel" id="telefone" name="telefone" placeholder="(11) 99999-9999">
              </div>
            </div>
            <div class="form-group">
              <label class="checkbox-label">
                <input type="checkbox" name="urgente" value="1">
                Este é um problema urgente que requer atenção imediata
              </label>
            </div>
            <button type="submit" name="submit_ticket" class="btn-primary" style="width:100%;justify-content:center;">
              <i class="fas fa-paper-plane"></i> Criar Chamado
            </button>
          </form>

          <?php if (isset($_POST['submit_ticket'])): ?>
          <div class="success-banner" id="success-banner">
            <div class="s-icon"><i class="fas fa-circle-check"></i></div>
            <div>
              <h4>Chamado registrado com sucesso!</h4>
              <p>Número: <strong>#TC-<?= rand(10000, 99999) ?></strong> &nbsp;·&nbsp; Aguarde confirmação no seu e-mail.</p>
            </div>
          </div>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ══ KNOWLEDGE BASE ══ -->
<section id="knowledge" class="section">
  <div class="container">
    <div class="section-label">Autoatendimento</div>
    <h2 class="section-title">Base de Conhecimento</h2>
    <p class="section-sub">Artigos e tutoriais para resolver os problemas mais comuns por conta própria.</p>

    <div class="knowledge-grid">
      <?php
      $articles = [
        ['reset-senha-windows.txt', 'fa-key',            'Resetar Senha do Windows',    'Passo a passo para redefinir sua senha de usuário no Windows 10/11.'],
        ['problemas-wifi.txt',      'fa-wifi',            'Problemas de Conexão Wi-Fi',  'Soluções para os problemas mais comuns de conectividade sem fio.'],
        ['configuracao-outlook.txt','fa-envelope',        'Configuração do Outlook',     'Como configurar sua conta de e-mail corporativo no Outlook.'],
        ['problemas-impressora.txt','fa-print',           'Problemas com Impressora',    'Soluções para impressoras que não funcionam ou imprimem com defeito.'],
        ['backup-arquivos.txt',     'fa-cloud-arrow-up',  'Backup de Arquivos',          'Como fazer backup dos seus arquivos importantes automaticamente.'],
      ];
      foreach ($articles as [$file, $icon, $title, $desc]):
      ?>
      <div class="knowledge-card">
        <div class="kc-icon"><i class="fas <?= $icon ?>"></i></div>
        <h3><?= $title ?></h3>
        <p><?= $desc ?></p>
        <a href="/shared/knowledge/<?= $file ?>" class="btn-link" download>
          Baixar Artigo <i class="fas fa-arrow-right"></i>
        </a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ══ CORPORATE RESOURCES ══ -->
<section id="resources" class="section" style="background:var(--surface);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
  <div class="container">
    <div class="section-label">Corporativo</div>
    <h2 class="section-title">Recursos Corporativos</h2>
    <p class="section-sub">Ferramentas, conteúdos e atualizações exclusivas para colaboradores TechCorp.</p>

    <div class="resources-grid">
      <?php
      $resources = [
        ['noticias.php',     'fa-newspaper',     'Notícias de TI',             'Últimas novidades e tendências do mundo da tecnologia corporativa.'],
        ['eventos.php',      'fa-calendar-days', 'Eventos Corporativos',       'Eventos exclusivos para networking, aprendizado e desenvolvimento.'],
        ['treinamentos.php', 'fa-graduation-cap','Treinamentos',               'Plataforma completa de cursos, certificações e capacitação.'],
        ['ferramentas.php',  'fa-screwdriver-wrench','Ferramentas Online',     'Utilize nossas ferramentas para aumentar a produtividade diária.'],
        ['politicas.php',    'fa-file-shield',   'Políticas e Procedimentos',  'Políticas de TI, procedimentos e documentos importantes da empresa.'],
        ['status.php',       'fa-signal',        'Status do Sistema',          'Monitore a disponibilidade de todos os serviços em tempo real.'],
      ];
      foreach ($resources as [$href, $icon, $title, $desc]):
      ?>
      <a href="/<?= $href ?>" class="resource-card">
        <div class="rc-icon"><i class="fas <?= $icon ?>"></i></div>
        <h3><?= $title ?></h3>
        <p><?= $desc ?></p>
        <span class="rc-arrow"><i class="fas fa-arrow-right"></i> Acessar</span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>

<script>
// Auto-ajuste de prioridade por categoria
document.getElementById('categoria')?.addEventListener('change', function(){
  const map = { 'Rede (Internet lenta, sem conexão)': 'alta', 'E-mail (Não envia / não recebe)': 'alta' };
  const pri = document.getElementById('prioridade');
  if (map[this.value] && pri.value === '') pri.value = map[this.value];
});
</script>
</body>
</html>
