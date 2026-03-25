# 📌 Sistema CRUD em PHP com Autenticação

## 📖 Descrição

Este projeto consiste em um sistema CRUD (Create, Read, Update, Delete) desenvolvido em PHP com integração a banco de dados MySQL.
O sistema permite o cadastro de usuários, autenticação (login), edição, exclusão e listagem de dados em um ambiente protegido por sessão.

---

## 🎯 Objetivo

O objetivo do projeto é aplicar conceitos de:

* Programação em PHP orientada a objetos
* Manipulação de banco de dados com PDO
* Operações CRUD
* Autenticação de usuários
* Uso de sessões

---

## 🛠️ Tecnologias Utilizadas

* PHP
* MySQL
* HTML5
* CSS3
* PDO (PHP Data Objects)

---

## 🗂️ Estrutura do Projeto

```
Projeto_crud/
│
├── index.php          # Página de login
├── registrar.php      # Cadastro de usuário
├── editar.php         # Edição de usuário
├── deletar.php        # Exclusão de usuário
├── portal.php         # Área protegida (dashboard)
├── logout.php         # Encerrar sessão
│
├── classes/
│   ├── Database.php   # Conexão com banco
│   └── Usuario.php    # Classe com regras CRUD
│
└── config/
    └── config.php     # Configuração da conexão
```

---

## 🧱 Banco de Dados

### Criar banco:

```sql
CREATE DATABASE bdcrud;
```

### Criar tabela:

```sql
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    sexo CHAR(1) NOT NULL,
    fone VARCHAR(15) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
);
```

---

## 🔐 Funcionalidades

* ✅ Cadastro de usuário
* ✅ Login com verificação de senha criptografada
* ✅ Listagem de usuários
* ✅ Edição de dados
* ✅ Exclusão de usuários
* ✅ Controle de sessão (acesso restrito)
* ✅ Logout do sistema

---

## 🔒 Segurança

* Senhas criptografadas com `password_hash()`
* Verificação com `password_verify()`
* Uso de `PDO` para evitar SQL Injection
* Controle de sessão com `$_SESSION`

---

## ▶️ Como Executar

1. Instale um servidor local (XAMPP, WAMP, etc.)
2. Coloque a pasta do projeto dentro de:

   ```
   htdocs (XAMPP)
   ```
3. Inicie o Apache e MySQL
4. Acesse o phpMyAdmin
5. Crie o banco `bdcrud` e a tabela `usuarios`
6. Acesse no navegador:

   ```
   http://localhost/Projeto_crud
   ```

---

## 📌 Observações

* O sistema não possui validações avançadas de formulário
* Pode ser melhorado com:

  * Layout responsivo
  * Validação de dados
  * Sistema de níveis de usuário
  * Proteção contra CSRF

---

## 👨‍💻 Autor

Projeto desenvolvido para fins acadêmicos com foco em aprendizado de PHP e CRUD.
