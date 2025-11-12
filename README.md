<h1 align="center">🏫 Sistema de Reservas de Salas - UniGuairacá</h1>

<p align="center">
  Sistema web desenvolvido em <b>Laravel</b> para gerenciamento de reservas de salas e auditórios do <b>Centro Universitário UniGuairacá</b>.
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.37.0-red?style=flat-square" />
  <img src="https://img.shields.io/badge/PHP-8.3-blue?style=flat-square" />
  <img src="https://img.shields.io/badge/MySQL-5.7-green?style=flat-square" />
  <img src="https://img.shields.io/badge/Bootstrap-5-blueviolet?style=flat-square" />
</p>

<hr/>

<h2>📋 Sobre o Projeto</h2>
<p>
Este sistema foi desenvolvido para resolver o problema de <b>conflitos de agendamento de salas</b> na UniGuairacá, permitindo que professores consultem disponibilidade e façam reservas de forma organizada, enquanto administradores gerenciam todo o sistema.
</p>

<hr/>

<h2>🎯 Funcionalidades Principais</h2>
<ul>
  <li>👥 Dois tipos de usuário: Administrador e Professor</li>
  <li>🚪 Gestão de Salas: CRUD completo de salas e auditórios</li>
  <li>📅 Sistema de Reservas: Agendamento com validação de conflitos</li>
  <li>🔍 Consulta de Disponibilidade: Visualização em tempo real</li>
  <li>📊 Dashboard: Estatísticas e relatórios</li>
  <li>🎨 Interface Responsiva: Design moderno com Bootstrap</li>
</ul>

<hr/>

<h2>🛠️ Tecnologias Utilizadas</h2>
<ul>
  <li><b>Backend:</b> Laravel 12.37.0</li>
  <li><b>Frontend:</b> Bootstrap 5, Blade Templates</li>
  <li><b>Banco de Dados:</b> MySQL</li>
  <li><b>Autenticação:</b> Laravel Breeze</li>
  <li><b>Icons:</b> Font Awesome</li>
  <li><b>PHP:</b> 8.3.17</li>
</ul>

<hr/>

<h2>🚀 Instalação Rápida</h2>

<h3>📦 Pré-requisitos</h3>
<ul>
  <li>PHP 8.3+</li>
  <li>Composer</li>
  <li>MySQL 5.7+</li>
  <li>Node.js 16+</li>
</ul>

<h3>⚙️ Passo a Passo para Rodar o Projeto</h3>

<ol>
  <li><b>Clone o repositório:</b>
    <pre><code>git clone https://github.com/ChristianKoziel/reservas-uniguairaca.git
cd reservas-uniguairaca</code></pre>
  </li>

  <li><b>Instale as dependências PHP:</b>
    <pre><code>composer install</code></pre>
  </li>

  <li><b>Configure o ambiente:</b>
    <pre><code>cp .env.example .env
php artisan key:generate</code></pre>
  </li>

  <li><b>Configure o banco de dados no arquivo .env:</b>
    <pre><code>DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reservas_uniguairaca
DB_USERNAME=root
DB_PASSWORD=</code></pre>
  </li>

  <li><b>Execute as migrações e seeders:</b>
    <pre><code>php artisan migrate --seed</code></pre>
  </li>

  <li><b>Instale e compile os assets:</b>
    <pre><code>npm install
npm run build</code></pre>
  </li>

  <li><b>Inicie o servidor:</b>
    <pre><code>php artisan serve</code></pre>
  </li>

  <li><b>Acesse o sistema:</b>
    <pre><code>http://localhost:8000</code></pre>
  </li>
</ol>

<hr/>

<h2>👤 Credenciais de Acesso</h2>
<p><b>Administrador:</b><br>
Email: <code>admin@uniguairaca.edu.br</code><br>
Senha: <code>admin123</code></p>

<p><b>Professores (2 usuários de teste):</b><br>
Email: <code>prof1@uniguairaca.edu.br</code> | Senha: <code>professor123</code><br>
Email: <code>prof2@uniguairaca.edu.br</code> | Senha: <code>professor123</code></p>

<hr/>

<h2>🎮 Como Usar o Sistema</h2>

<h3>👨‍🏫 Para Professores</h3>
<ol>
  <li>Faça login com <code>prof1@uniguairaca.edu.br</code> / <code>professor123</code></li>
  <li>Consulte a disponibilidade de salas na aba <b>“Disponibilidade”</b></li>
  <li>Faça reservas informando data, horário e motivo</li>
  <li>Acompanhe suas reservas em <b>“Minhas Reservas”</b></li>
</ol>

<h3>👨‍💼 Para Administradores</h3>
<ol>
  <li>Faça login com <code>admin@uniguairaca.edu.br</code> / <code>admin123</code></li>
  <li>Acesse o painel administrativo no menu <b>“Admin”</b></li>
  <li>Cadastre novas salas em <b>“Nova Sala”</b></li>
  <li>Gerencie professores em <b>“Gerenciar Professores”</b></li>
  <li>Visualize todas as reservas do sistema</li>
</ol>

<hr/>

<h2>🗂️ Estrutura do Banco de Dados</h2>
<ul>
  <li><b>users</b> - Usuários do sistema (admins e professores)</li>
  <li><b>salas</b> - Salas e auditórios disponíveis</li>
  <li><b>reservas</b> - Reservas realizadas</li>
  <li><b>sessions</b> - Sessões de usuário</li>
  <li><b>migrations</b> - Controle de migrações</li>
</ul>

<hr/>

<h2>🔧 Comandos Úteis para Desenvolvimento</h2>
<pre><code># Recriar todo o banco com dados de teste
php artisan migrate:fresh --seed

# Limpar todo o cache
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Ver todas as rotas disponíveis
php artisan route:list

# Executar testes (se houver)
php artisan test
</code></pre>

<hr/>

<h2>🐛 Solução de Problemas Comuns</h2>

<p><b>Erro de migração:</b></p>
<pre><code>php artisan migrate:fresh --seed</code></pre>

<p><b>Erro de assets:</b></p>
<pre><code>npm run build</code></pre>

<p><b>Erro de permissões (Linux/Mac):</b></p>
<pre><code>chmod -R 775 storage bootstrap/cache</code></pre>

<hr/>

<h2>🎨 Personalização</h2>
<p>O sistema usa as cores institucionais da UniGuairacá:</p>
<ul>
  <li>Azul Principal: <code>#2b77b9</code></li>
  <li>Azul Escuro: <code>#1e5a8a</code></li>
</ul>

<hr/>

<h2>📝 Funcionalidades Implementadas</h2>
<ul>
  <li>✅ Autenticação com dois níveis de acesso</li>
  <li>✅ CRUD completo de salas</li>
  <li>✅ Sistema de reservas com validação de conflitos</li>
  <li>✅ Consulta de disponibilidade visual</li>
  <li>✅ Dashboard administrativo</li>
  <li>✅ Gestão de usuários professores</li>
  <li>✅ Interface responsiva</li>
  <li>✅ Validações em português</li>
</ul>

<hr/>

<h2>👨‍💻 Desenvolvedor</h2>
<p>
<b>Christian Koziel</b><br>
📧 <a href="mailto:christiankoziel@hotmail.com">christiankoziel@hotmail.com</a><br>
🐙 <a href="https://github.com/ChristianKoziel" target="_blank">@ChristianKoziel</a>
</p>

<hr/>

<h2>📄 Licença</h2>
<p>
Este projeto foi desenvolvido para fins acadêmicos como trabalho da disciplina de <b>Desenvolvimento Web</b> do <b>Centro Universitário UniGuairacá</b>.
</p>

<hr/>

<p><b>💡 Dica:</b> Após instalar, teste primeiro como <b>Administrador</b> para cadastrar salas, depois como <b>Professor</b> para fazer reservas!</p>

<p><b>⚠️ Nota:</b> Sistema desenvolvido para o curso de <b>Análise e Desenvolvimento de Sistemas</b> da UniGuairacá - 2025.</p>
