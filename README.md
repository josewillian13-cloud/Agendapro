<div align="center">
  <h1>AgendaPro</h1>
  <p><strong>Sistema web moderno para gestão centralizada de contatos, relatórios em PDF e controle administrativo de usuários.</strong></p>

  <p>
    <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel" />
    <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP" />
    <img src="https://img.shields.io/badge/Tailwind_CSS-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS" />
    <img src="https://img.shields.io/badge/SQLite-07405E?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite" />
    <img src="https://img.shields.io/badge/Vite-646CFF?style=for-the-badge&logo=vite&logoColor=white" alt="Vite" />
  </p>

  <p>
    <a href="#-sobre-o-projeto">Sobre</a> •
    <a href="#-funcionalidades">Funcionalidades</a> •
    <a href="#-arquitetura">Arquitetura</a> •
    <a href="#-como-executar">Como Executar</a> •
    <a href="#-testes">Testes</a>
  </p>
</div>

---

## Sobre o Projeto

O **AgendaPro** é uma aplicação full-stack desenvolvida com **Laravel** e **Tailwind CSS**, projetada para organizar contatos pessoais ou corporativos com segurança, agilidade e controle de acesso granular. O sistema conta com autenticação completa, exportação de documentos em PDF e um painel administrativo dedicado para gestão de contas e permissões.

---

## Funcionalidades

| Módulo | Recursos Disponíveis |
| :--- | :--- |
| **Autenticação & Perfil** | Cadastro, login, recuperação de senha, verificação de e-mail e edição/exclusão de conta. |
| **Gestão de Contatos** | Criação, listagem, edição e exclusão de contatos com feedback visual instantâneo via *Toasts*. |
| **Relatórios em PDF** | Geração e exportação formatada da base de contatos em arquivo PDF (`contacts/pdf`). |
| **Painel Administrativo** | Gerenciamento de usuários, controle de papéis (*Roles*) e ativação/bloqueio de contas. |
| **Segurança & Rotas** | Middlewares dedicados (`CheckActiveUser` e `EnsureUserIsAdmin`) para proteção de rotas e sessões. |

---

## Arquitetura

A estrutura do projeto segue o padrão **MVC** do Laravel aliado a componentes **Blade** modulares:

```text
agendapro/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # AdminController, ContactController, DashboardController, ProfileController
│   │   └── Middleware/       # CheckActiveUser, EnsureUserIsAdmin
│   └── Models/               # Contact, User
├── database/
│   ├── migrations/           # Estrutura de usuários (com role/status), contatos, cache e filas
│   └── seeders/              # AdminSeeder e DatabaseSeeder
├── resources/
│   └── views/
│       ├── admin/            # Painel administrativo de usuários
│       ├── auth/             # Fluxo completo de autenticação
│       ├── components/       # Modais, botões, inputs e alertas Toast
│       └── contacts/         # Telas de CRUD e layout de exportação PDF
└── routes/                   # Definições de rotas web e autenticação