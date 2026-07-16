# 🔐 Sistema de Login em PHP

Sistema de autenticação de usuários desenvolvido com PHP, MySQL, HTML, CSS e JavaScript.

O projeto permite cadastro de usuários, login seguro utilizando senha criptografada (bcrypt), controle de sessão e logout.

---

##  Demonstração


### Tela de Login

![Tela de Login](screenshots/login.png.png)

---

### Tela de Cadastro

![Tela de Cadastro](screenshots/cadastro.png.png)

---

### Sistema

![Sistema](screenshots/sistema.png.png)

---

### Home

![Home](screenshots/home.png.png)

---

##  Funcionalidades

- Cadastro de usuários
- Login com e-mail e senha
- Senhas criptografadas com `password_hash()`
- Verificação utilizando `password_verify()`
- Controle de sessões
- Logout seguro
- Proteção contra SQL Injection utilizando Prepared Statements

---

## 🛠 Tecnologias utilizadas

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP

---

## 📋 Requisitos

- PHP 8.0 ou superior
- MySQL ou MariaDB
- XAMPP
- Navegador Web


## 📁 Estrutura do projeto

```
Projeto-login-senha/
│
├── assets/
│   ├── css/
│   ├── img/
│   └── javascript/
│
├── cadastro.php
├── home.php
├── sistema.php
├── sair.php
├── testlogin.php
├── config.example.php
├── README.md
└── formulario-login.sql
```

---

## ⚙️ Como executar

1. Instale o XAMPP.

2. Clone este repositório.

3. Copie a pasta para:

```
xampp/htdocs/
```

4. Crie um banco chamado:

```
formulario-login
```

5. Importe o arquivo:

```
formulario-login.sql
```

6. Renomeie:

```
config.example.php
```

para

```
config.php
```

7. Configure o usuário e senha do seu MySQL.

8. Inicie o Apache e o MySQL.

9. Acesse:

```
http://localhost/Projeto-login-senha/
```

---

## 🔒 Segurança

Este projeto utiliza:

- Prepared Statements
- Password Hash (bcrypt)
- Password Verify
- Controle de Sessão
- Logout seguro

---

## 👨‍💻 Autor

Gabriel Soriano Albuquerque

LinkedIn: (adicione aqui)

GitHub: (adicione aqui)