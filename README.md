# 📰 Portal InfoBR — Projeto de Desenvolvimento Web

## Como rodar o projeto

### 1. Configurar o banco de dados
Abra o phpMyAdmin (ou MySQL Workbench) e execute o arquivo `banco.sql`.
Isso vai criar o banco `portal_noticias` com as tabelas necessárias.

### 2. Configurar a conexão
Edite o arquivo `includes/banco.php` e coloque os dados do seu servidor:
```php
define('DB_HOST', 'localhost');
define('DB_NOME', 'portal_noticias');
define('DB_USUARIO', 'root');    // seu usuário MySQL
define('DB_SENHA', '');          // sua senha MySQL
```

### 3. Colocar na pasta do servidor
- Se usar XAMPP: colte a pasta em `C:/xampp/htdocs/portal-noticias`
- Se usar WAMP: coloque em `C:/wamp/www/portal-noticias`

### 4. Acessar no navegador
Abra: `http://localhost/portal-noticias/`

---

## Estrutura do projeto
```
portal-noticias/
├── index.php               ← página inicial com lista de notícias
├── banco.sql               ← script para criar o banco
├── includes/
│   ├── banco.php           ← configuração da conexão
│   ├── sessao.php          ← funções de autenticação
│   ├── cabecalho.php       ← header reutilizável
│   └── rodape.php          ← footer reutilizável
├── pages/
│   ├── login.php           ← formulário de login
│   ├── cadastro.php        ← cadastro de usuário
│   ├── logout.php          ← encerrar sessão
│   ├── minha-conta.php     ← gerenciar perfil + minhas notícias
│   ├── noticia.php         ← página de notícia completa
│   ├── nova-noticia.php    ← cadastrar nova notícia (requer login)
│   ├── editar-noticia.php  ← editar notícia (apenas o autor)
│   └── deletar-noticia.php ← deletar notícia (apenas o autor)
└── assets/
    └── css/
        └── estilo.css      ← toda a estilização do portal
```

## Funcionalidades implementadas

- ✅ Cadastro de usuários com hash de senha (password_hash)
- ✅ Login e logout com sessões PHP
- ✅ Edição de perfil (nome, email, senha)
- ✅ Exclusão de conta (com confirmação de senha)
- ✅ Cadastro de notícias (apenas logado)
- ✅ Listagem pública na home com destaque para a mais recente
- ✅ Página individual de notícia
- ✅ Edição e exclusão de notícia (apenas o autor)
- ✅ Autor vinculado à notícia via chave estrangeira
- ✅ Proteção contra SQL Injection (prepared statements)
- ✅ Interface responsiva

## Tecnologias usadas
- PHP 7+ (MySQLi com prepared statements)
- MySQL / MariaDB
- HTML5 + CSS3 (sem framework externo, CSS próprio)
- Sessões PHP para autenticação
