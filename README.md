<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>UniGuairacá — Sistema de Reservas de Salas</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

  <!-- Badges (ex.: shields.io) - você pode substituir pelos seus links -->
  <meta name="description" content="Sistema web em Laravel para gerenciamento de reservas de salas do Centro Universitário UniGuairacá.">

  <style>
    :root{
      --brand-blue:#2b77b9;
      --brand-blue-dark:#1e5a8a;
      --glass: rgba(255,255,255,0.06);
      --card-radius: 14px;
    }
    body{
      background: linear-gradient(180deg,#f6f9fc 0%, #eef6fb 100%);
      font-family: Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
      color:#213547;
      -webkit-font-smoothing:antialiased;
    }
    .hero{
      background: linear-gradient(90deg,var(--brand-blue), var(--brand-blue-dark));
      color:#fff;
      border-radius: 16px;
      padding: 36px;
      box-shadow: 0 10px 30px rgba(43,119,185,0.15);
    }
    .feature {
      border-radius: var(--card-radius);
      background: #fff;
      box-shadow: 0 8px 24px rgba(36,59,85,0.06);
      padding: 20px;
      height:100%;
    }
    .tech-badge {
      display:inline-flex;
      gap:8px;
      align-items:center;
      background:var(--glass);
      padding:8px 10px;
      border-radius:999px;
      color:#fff;
      font-weight:600;
      font-size:13px;
      margin-right:8px;
    }
    .cta-btn{
      border-radius:10px;
      padding:10px 18px;
      font-weight:600;
      box-shadow: 0 6px 18px rgba(30,90,138,0.18);
    }
    .small-muted { color:#6b7c89; }
    pre.install { background:#0f1724; color:#dbeafe; padding:14px; border-radius:10px; overflow:auto; }
    .screenshot-placeholder {
      border-radius:10px;
      background: linear-gradient(90deg, rgba(43,119,185,0.05), rgba(30,90,138,0.04));
      border:1px dashed rgba(43,119,185,0.12);
      min-height:140px;
      display:flex;
      align-items:center;
      justify-content:center;
      color: #2b77b9;
      font-weight:700;
    }
    footer.small { color:#94a3b8; font-size:13px; }
    @media (max-width:576px){
      .hero { padding:22px; }
    }
  </style>
</head>
<body>
  <div class="container py-5">

    <!-- HERO -->
    <div class="hero mb-4">
      <div class="row align-items-center">
        <div class="col-md-8">
          <h1 class="mb-1"><i class="fas fa-door-open me-2"></i>UniGuairacá — Sistema de Reservas de Salas</h1>
          <p class="mb-3 small-muted">Sistema web em Laravel para agendamento e gestão de salas e auditórios — pensado para professores e administradores.</p>

          <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="badge bg-light text-dark"><i class="fas fa-check-circle me-1"></i> Autenticação (Admin & Professor)</span>
            <span class="badge bg-light text-dark"><i class="fas fa-calendar-alt me-1"></i> Validação de conflitos</span>
            <span class="badge bg-light text-dark"><i class="fas fa-chart-pie me-1"></i> Dashboard & Relatórios</span>
          </div>

          <div class="mt-4">
            <a href="#instalacao" class="btn btn-light cta-btn me-2"><i class="fas fa-rocket me-2"></i>Rodar localmente</a>
            <a href="#funcionalidades" class="btn btn-outline-light cta-btn"><i class="fas fa-list me-2"></i>Ver funcionalidades</a>
          </div>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
          <div class="tech-badge"><i class="fab fa-laravel"></i>&nbsp; Laravel 12.37.0</div>
          <div class="tech-badge"><i class="fab fa-php"></i>&nbsp; PHP 8.3.17</div>
          <div class="tech-badge"><i class="fas fa-database"></i>&nbsp; MySQL</div>
        </div>
      </div>
    </div>

    <!-- SUMMARY / QUICK INFO -->
    <div class="row g-3 mb-4">
      <div class="col-md-8">
        <div class="feature">
          <h5><i class="fas fa-info-circle me-2"></i>Sobre o projeto</h5>
          <p class="mb-0 small-muted">
            Resolva conflitos de agenda com um CRUD completo de salas, consulta de disponibilidade em tempo real, e um painel administrativo para controlar reservas e usuários.
          </p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature">
          <h6 class="mb-2">Credenciais de teste</h6>
          <ul class="mb-0">
            <li><strong>Admin</strong> — admin@uniguairaca.edu.br / admin123</li>
            <li><strong>Prof</strong> — prof1@uniguairaca.edu.br / professor123</li>
            <li><strong>Prof</strong> — prof2@uniguairaca.edu.br / professor123</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- FEATURES -->
    <div id="funcionalidades" class="row gy-4 mb-4">
      <div class="col-md-4">
        <div class="feature text-center">
          <i class="fas fa-users fa-2x mb-2" style="color:var(--brand-blue)"></i>
          <h6>Usuários</h6>
          <p class="small-muted">Admin e Professores com permissões separadas.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature text-center">
          <i class="fas fa-door-open fa-2x mb-2" style="color:var(--brand-blue)"></i>
          <h6>Gestão de Salas</h6>
          <p class="small-muted">CRUD completo para salas e auditórios.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature text-center">
          <i class="fas fa-calendar-plus fa-2x mb-2" style="color:var(--brand-blue)"></i>
          <h6>Reservas</h6>
          <p class="small-muted">Agendamento com verificação automática de conflitos.</p>
        </div>
      </div>
    </div>

    <!-- INSTALL -->
    <div id="instalacao" class="row mb-4">
      <div class="col-lg-7">
        <div class="feature">
          <h5><i class="fas fa-download me-2"></i>Instalação Rápida</h5>
          <ol class="small-muted">
            <li>Clone o repositório: <code>git clone https://github.com/ChristianKoziel/reservas-uniguairaca.git</code></li>
            <li>Instale dependências: <code>composer install</code></li>
            <li>Copie o .env e gere a chave: <code>cp .env.example .env &amp;&amp; php artisan key:generate</code></li>
            <li>Configure o banco e rode as migrações: <code>php artisan migrate --seed</code></li>
            <li>Compile assets: <code>npm install &amp;&amp; npm run build</code></li>
            <li>Execute: <code>php artisan serve</code> (acessar <code>http://localhost:8000</code>)</li>
          </ol>
          <pre class="install"><code>php artisan migrate --seed
npm install
npm run build
php artisan serve</code></pre>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="feature">
          <h6 class="mb-2">Comandos úteis</h6>
          <ul class="small-muted mb-0">
            <li><code>php artisan migrate:fresh --seed</code> — recriar banco</li>
            <li><code>php artisan route:list</code> — ver rotas</li>
            <li><code>php artisan config:clear</code> — limpar cache</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- SCREENSHOT & CTA -->
    <div class="row mb-4">
      <div class="col-md-8">
        <div class="feature">
          <h5><i class="fas fa-image me-2"></i>Prévia</h5>
          <div class="screenshot-placeholder mb-2">Coloque aqui uma imagem/screenshot do Dashboard</div>
          <p class="small-muted mb-0">Dica: capture o painel administrativo com as estatísticas e salve em <code>/docs/screenshots/dashboard.png</code>.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature text-center">
          <h6>Deseja personalizar?</h6>
          <p class="small-muted">Trocar cores, logos ou credenciais é fácil — edite as variáveis SCSS/CSS e as seeds.</p>
          <a href="#" class="btn btn-primary mt-2">Fazer Fork</a>
        </div>
      </div>
    </div>

    <!-- ABOUT & CONTACT -->
    <div class="row mb-4">
      <div class="col-md-8">
        <div class="feature">
          <h5><i class="fas fa-user-gear me-2"></i>Sobre o Desenvolvedor</h5>
          <p class="mb-1 small-muted"><strong>Christian Koziel</strong> — Desenvolvedor |  Análise e Desenvolvimento de Sistemas</p>
          <p class="mb-0 small-muted">GitHub: <a href="https://github.com/ChristianKoziel" target="_blank">ChristianKoziel</a> · Email: <a href="mailto:christiankoziel@hotmail.com">christiankoziel@hotmail.com</a></p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="feature text-center">
          <h6>Licença</h6>
          <p class="small-muted mb-0">Projeto acadêmico — consulte o arquivo <code>LICENSE</code>.</p>
        </div>
      </div>
    </div>

    <footer class="text-center py-3 small">
      <div>Feito com <i class="fas fa-heart text-danger"></i> por <strong>Christian Koziel</strong> · UniGuairacá — 2025</div>
    </footer>

  </div>

  <!-- Bootstrap JS (opcional) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
