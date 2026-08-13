Coffee Shop

Sistema web para gerenciamento de cafés, desenvolvido com PHP e PostgreSQL.

Tecnologias

* PHP 8.5
* PostgreSQL
* PDO
* Composer
* PHP dotenv
* HTML/CSS

Funcionalidades

* Cadastro de cafés
* Listagem de cafés
* Edição de cafés
* Exclusão de cafés
* Controle de preço e estoque
* Conexão segura com PostgreSQL através de variáveis de ambiente

Estrutura

```text
coffee-shop/
├── config/
│   └── database.php
├── public/
│   ├── index.php
│   ├── cadastrar.php
│   ├── editar.php
│   └── excluir.php
├── .env.example
├── .gitignore
├── composer.json
├── composer.lock
└── README.md
```

Como executar

```bash
composer install
php -S localhost:8000
```

Acesse:

```text
http://localhost:8000/public/
```

Configure as credenciais do PostgreSQL no arquivo `.env` utilizando `.env.example` como referência.
