# VecView EPI System

Sistema de Gerenciamento de Equipamentos de Proteção Individual (EPI) em PHP puro.

## Requisitos

- PHP 8.1 ou superior
- MySQL 5.7+ ou MariaDB 10.3+
- Extensões PHP: PDO, PDO_MySQL, JSON

## Instalação

### 1. Configurar o Banco de Dados

```bash
# Copie o arquivo de ambiente
cp .env.example .env

# Edite o arquivo .env com suas credenciais de banco de dados
```

### 2. Criar o Banco de Dados

```bash
# Execute o script de migração
php database/migrate.php --seed
```

Ou importe manualmente:

```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seeds.sql
```

### 3. Instalar Dependências

```bash
composer install
```

### 4. Iniciar o Servidor

```bash
# Usando o servidor PHP embutido
php -S localhost:8000 -t public

# Ou use o script do composer
composer serve
```

Acesse: http://localhost:8000

## Credenciais de Teste

| E-mail | Senha | Perfil |
|--------|-------|--------|
| admin@vecview.com | password | Administrador |
| joao@vecview.com | password | Supervisor |
| maria@vecview.com | password | Funcionário |

## Funcionalidades

### Para Funcionários
- Criar solicitações de EPI
- Acompanhar status das solicitações
- Confirmar recebimento com assinatura digital e foto

### Para Supervisores/Administradores
- Aprovar ou rejeitar solicitações
- Visualizar todas as solicitações pendentes
- Gerenciar usuários

## Estrutura do Projeto

```
vector/
├── app/
│   ├── Controllers/     # Controladores da aplicação
│   ├── Core/           # Classes base (Database, Router, Model, Controller)
│   ├── Middleware/     # Middlewares (autenticação, etc.)
│   └── Models/         # Modelos de dados
├── config/             # Arquivos de configuração
├── database/
│   ├── schema.sql      # Estrutura do banco de dados
│   ├── seeds.sql       # Dados iniciais
│   └── migrate.php     # Script de migração
├── public/             # Arquivos públicos (index.php, assets)
│   └── assets/         # CSS, JS, imagens (Velzon template)
├── resources/
│   └── views/          # Templates PHP
├── routes/
│   └── web.php         # Definição de rotas
├── vendor/             # Dependências do Composer
├── .env                # Variáveis de ambiente
└── composer.json       # Configuração do Composer
```

## API de Rotas

| Método | Rota | Descrição |
|--------|------|-----------|
| GET | / | Dashboard |
| GET | /login | Página de login |
| POST | /login | Autenticação |
| GET | /logout | Sair |
| GET | /register | Página de cadastro |
| POST | /register | Cadastrar usuário |
| GET | /epi | Lista de solicitações |
| GET | /epi/create | Nova solicitação |
| POST | /epi/store | Salvar solicitação |
| GET | /epi/{id} | Detalhes da solicitação |
| GET | /epi/{id}/signature | Confirmar recebimento |
| POST | /epi/{id}/confirm | Enviar confirmação |
| POST | /epi/{id}/approve | Aprovar solicitação |
| POST | /epi/{id}/reject | Rejeitar solicitação |
| GET | /profile | Perfil do usuário |
| GET | /notifications | Notificações |

## Tecnologias

- PHP 8.1+
- MySQL/MariaDB
- Bootstrap 5 (Velzon Template)
- SignaturePad.js (assinatura digital)
- Rem Icon / Box Icons

## Licença

Uso interno - VecView © 2025
