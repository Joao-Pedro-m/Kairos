# ⏳ Kairos - Academic & Performance Time Tracker

> *"Kairos is an Academic Time Tracker for students to track time allocation across different subjects and projects, providing insights into weekly consistency and monthly progress."*

## 📖 Sobre o Projeto

**Kairos** é uma aplicação web focada na gestão de tempo, alocação de esforço e análise de consistência de estudos. Diferente de um cronômetro comum, o Kairos organiza o tempo de estudo em uma hierarquia de **Programas/Vínculos** (Universidade, Vestibular/ENEM, Concursos Públicos ou Projetos Gerais) e **Disciplinas**, acompanhando metas semanais versionadas e histórico detalhado em uma arquitetura **Multi-tenant** com **Controle de Permissões (RBAC)**.

O nome *Kairos* vem do grego e representa o "momento oportuno" ou "tempo de qualidade", em contraposição a *Chronos* (apenas a passagem sequencial do tempo).

---

## 🚀 Tecnologias Utilizadas

- **Back-end:** PHP 8.x (Orientado a Objetos, padrão MVC nativo, PDO com Prepared Statements)
- **Banco de Dados:** MySQL 8.0 (`utf8mb4`, modelagem relacional Multi-tenant e controle de permissões)
- **Front-end:** HTML5, Vanilla JavaScript (Fetch API e `localStorage`)
- **Estilização:** Tailwind CSS (Design responsivo)

---

## 🏛 Decisões de Arquitetura (ADRs)

- **ADR 01 — Padrão MVC Clássico:** Separação clara entre *Models* (acesso a dados e regras de negócio), *Views* (interface) e *Controllers* (fluxo e requisições).
- **ADR 02 — PHP Puro MVC:** Roteador próprio (`core/Router.php`) e Front Controller (`public/index.php`) sem dependência de frameworks pesados.
- **ADR 03 — Persistência do Cronômetro no Front-end:** Uso de `localStorage` com timestamp inicial para evitar perda de sessão caso a página seja recarregada, sincronizando via Fetch API (`POST /session/stop`).
- **ADR 04 — Hierarquia de Contextos:** Disciplinas (`subjects`) vinculadas a Programas de Estudo (`study_programs`).
- **ADR 05 — Versionamento Temporal de Metas:** Alterações de metas semanais são registradas em `subject_goal_history` com datas de vigência (`start_date` e `end_date`), preservando o histórico de semanas anteriores.
- **ADR 06 — Isolamento Multi-Tenant & Permissões (RBAC):** Todos os dados de estudo são isolados por `user_id`, e o acesso às funcionalidades é controlado pelas tabelas `permissions` e `user_permissions`.

---

## ✅ Funcionalidades Implementadas

- **Autenticação & Multi-usuários (`/login`, `/register`):**
  - Login seguro com `password_hash` (`BCRYPT`) e regeneração de sessão.
  - Auto-cadastro público de estudantes com isolamento completo de dados.
- **Gestão de Usuários e Permissões (`/users`):**
  - Painel exclusivo para administradores (`manage_users`).
  - Controle granular de permissões por usuário:
    - `manage_users`: Gerenciar usuários e permissões
    - `manage_programs`: Criar, editar, arquivar e excluir programas/vínculos
    - `manage_subjects`: Cadastrar, editar vínculos e excluir disciplinas
    - `manage_goals`: Definir e editar metas semanais
    - `manual_session_log`: Registrar sessões manuais e excluir registros do histórico
    - `use_timer`: Utilizar o cronômetro de estudos no Dashboard
- **Programas de Estudo e Vínculos (`/programs`):**
  - Cadastro e gerenciamento de contextos (Universidade, Vestibular/ENEM, Concurso Público, Geral) com instituição e data-alvo.
  - Ferramenta de vínculo rápido para associar disciplinas a programas.
- **Disciplinas e Metas Semanais (`/subjects`):**
  - Cadastro de matérias com código/sigla, cor personalizada, vínculo a programa e meta semanal.
  - Edição de vínculo e versionamento automático de metas semanais (ADR 05).
- **Dashboard & Cronômetro (`/dashboard`):**
  - Indicadores em tempo real de horas estudadas na semana, meta semanal global dinâmica e progresso percentual por disciplina.
  - Cronômetro integrado com suporte a anotações da sessão e recuperação automática de estado via `localStorage`.
- **Histórico Completo e Registro Manual (`/history`):**
  - Resumo consolidado (semana, mês, total acumulado e total de sessões).
  - Lançamento manual de sessões de estudo retroativas.
  - Filtros por programa e por disciplina.
  - Tabela de histórico de versionamento de metas.

---

## 📂 Estrutura de Diretórios

```text
Kairos/
├── config/
│   └── Database.php            # Conexão singleton PDO com o MySQL
├── core/
│   ├── Auth.php                # Sessão, autenticação e verificação de permissões (RBAC)
│   ├── Model.php               # Classe base abstrata para os Models
│   └── Router.php              # Roteador HTTP (GET/POST)
├── controllers/
│   ├── Controller.php          # Classe base de Controllers (renderização de Views)
│   ├── AuthController.php      # Login, Logout e Registro de conta
│   ├── DashboardController.php # Dashboard e resumo semanal
│   ├── ProgramController.php   # CRUD de Programas de Estudo / Vínculos
│   ├── SubjectController.php   # CRUD de Disciplinas e atualização de Metas
│   ├── SessionController.php   # Endpoints JSON do Cronômetro (Fetch API)
│   ├── HistoryController.php   # Histórico de sessões e lançamento manual
│   └── UserController.php      # Administração de usuários e matriz de permissões
├── models/
│   ├── User.php                # Usuários
│   ├── Permission.php          # Permissões e vínculos user_permissions
│   ├── StudyProgram.php        # Programas de estudo
│   ├── Subject.php             # Disciplinas
│   ├── SubjectGoal.php         # Versionamento temporal de metas (ADR 05)
│   └── StudySession.php        # Sessões de estudo e métricas
├── views/
│   ├── layout/app.php          # Layout principal com sidebar responsiva
│   ├── auth/                   # Telas de Login e Cadastro
│   ├── dashboard/              # Tela principal e Cronômetro
│   ├── programs/               # Gestão de Programas e Vínculos
│   ├── subjects/               # Gestão de Disciplinas e Metas
│   ├── history/                # Histórico de sessões, filtros e metas
│   ├── users/                  # Gestão de Usuários e Permissões
│   └── errors/403.php          # Página de Acesso Restrito (403)
├── public/
│   ├── .htaccess               # Rewrite para Apache
│   ├── index.php               # Front Controller e declaração de rotas
│   └── assets/js/timer.js      # Lógica do cronômetro (localStorage + Fetch API)
└── schema.sql                  # Script SQL completo de criação do banco e tabelas
```

---

## ⚙️ Como Configurar e Rodar o Projeto

### 1. Clonar o repositório
```bash
git clone https://github.com/Joao-Pedro-m/Kairos.git
cd Kairos
```

### 2. Criar o Banco de Dados MySQL
Importe o arquivo `schema.sql` no seu servidor MySQL:
```bash
mysql -u root -p < schema.sql
```

### 3. Configurar as credenciais de conexão
Verifique ou ajuste o host, usuário e senha do seu MySQL em `config/Database.php`:
```php
$host = '127.0.0.1';
$db   = 'kairos_db';
$user = 'root';
$pass = '12345';
```

### 4. Iniciar o servidor
Utilizando o servidor embutido do PHP apontando para o diretório `public/`:
```bash
php -S localhost:8000 -t public public/index.php
```

### 5. Acessar a aplicação
1. Acesse `http://localhost:8000/setup` na primeira execução para garantir a criação do usuário administrador padrão com todas as permissões.
2. Faça login em `http://localhost:8000/login` com:
   - **E-mail:** `admin@kairos.com`
   - **Senha:** `123456`
