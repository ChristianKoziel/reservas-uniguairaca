🏫 Sistema de Reservas de Salas - UniGuairacá
Sistema web desenvolvido em Laravel para gerenciamento de reservas de salas e auditórios do Centro Universitário UniGuairacá.

📋 Sobre o Projeto
Este sistema foi desenvolvido para resolver o problema de conflitos de agendamento de salas na UniGuairacá, permitindo que professores consultem disponibilidade e façam reservas de forma organizada, enquanto administradores gerenciam todo o sistema.

🎯 Funcionalidades Principais
👥 Dois tipos de usuário: Administrador e Professor

🚪 Gestão de Salas: CRUD completo de salas e auditórios

📅 Sistema de Reservas: Agendamento com validação de conflitos

🔍 Consulta de Disponibilidade: Visualização em tempo real

📊 Dashboard: Estatísticas e relatórios

🎨 Interface Responsiva: Design moderno com Bootstrap

🛠️ Tecnologias Utilizadas
Backend: Laravel 12.37.0

Frontend: Bootstrap 5, Blade Templates

Banco de Dados: MySQL

Autenticação: Laravel Breeze

Icons: Font Awesome

PHP: 8.3.17

🚀 Instalação Rápida
Pré-requisitos
PHP 8.3+

Composer

MySQL 5.7+

Node.js 16+

Passo a Passo para Rodar o Projeto
Clone o repositório

bash
git clone https://github.com/ChristianKoziel/reservas-uniguairaca.git
cd reservas-uniguairaca
Instale as dependências PHP

bash
composer install
Configure o ambiente

bash
cp .env.example .env
php artisan key:generate
Configure o banco de dados no arquivo .env

env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=reservas_uniguairaca
DB_USERNAME=root
DB_PASSWORD=
Execute as migrações e seeders (CRIA O BANCO E DADOS DE TESTE)

bash
php artisan migrate --seed
Instale e compile os assets

bash
npm install
npm run build
Inicie o servidor

bash
php artisan serve
Acesse o sistema

text
http://localhost:8000
👤 Credenciais de Acesso (Já criadas automaticamente)
Administrador
Email: admin@uniguairaca.edu.br

Senha: admin123

Professores (2 usuários de teste)
Email: prof1@uniguairaca.edu.br

Senha: professor123

Email: prof2@uniguairaca.edu.br

Senha: professor123

🎮 Como Usar o Sistema
Para Professores:
Faça login com prof1@uniguairaca.edu.br / professor123

Consulte a disponibilidade de salas na aba "Disponibilidade"

Faça reservas informando data, horário e motivo

Acompanhe suas reservas em "Minhas Reservas"

Para Administradores:
Faça login com admin@uniguairaca.edu.br / admin123

Acesse o painel administrativo no menu "Admin"

Cadastre novas salas em "Nova Sala"

Gerencie professores em "Gerenciar Professores"

Visualize todas as reservas do sistema

🗂️ Estrutura do Banco de Dados
O sistema cria automaticamente estas tabelas:

users - Usuários do sistema (admins e professores)

salas - Salas e auditórios disponíveis

reservas - Reservas realizadas

sessions - Sessões de usuário

migrations - Controle de migrações

🔧 Comandos Úteis para Desenvolvimento
bash
# Recriar todo o banco com dados de teste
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
🐛 Solução de Problemas Comuns
Erro de migração:
bash
# Se houver erro nas migrações, execute:
php artisan migrate:fresh --seed
Erro de assets:
bash
# Se o CSS/JS não carregar:
npm run build
Erro de permissões:
bash
# No Linux/Mac, garantir permissões:
chmod -R 775 storage bootstrap/cache
🎨 Personalização
O sistema usa as cores institucionais da UniGuairacá:

Azul Principal: #2b77b9

Azul Escuro: #1e5a8a

📝 Funcionalidades Implementadas
✅ Completas:
Autenticação com dois níveis de acesso

CRUD completo de salas

Sistema de reservas com validação de conflitos

Consulta de disponibilidade visual

Dashboard administrativo

Gestão de usuários professores

Interface responsiva

Validações em português

👨‍💻 Desenvolvedor
Christian Koziel

GitHub: @ChristianKoziel

Email: christiankoziel@hotmail.com

📄 Licença
Este projeto foi desenvolvido para fins acadêmicos como trabalho da disciplina de Desenvolvimento Web do Centro Universitário UniGuairacá.

💡 Dica: Após instalar, teste primeiro como administrador para cadastrar salas, depois como professor para fazer reservas!

⚠️ Nota: Sistema desenvolvido para o curso de Análise e Desenvolvimento de Sistemas da UniGuairacá - 2025