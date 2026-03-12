# 🛠️ Sistema Helpdesk - Gestão de Chamados

<div align="center">
  <img src="https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white" />
  <img src="https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
  <img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white" />
</div>

---

## 📝 Sobre o Projeto
Este projeto foi desenvolvido com o objetivo de consolidar conhecimentos em arquitetura MVC (Model-View-Controller) utilizando o framework Laravel. O foco principal foi implementar operações CRUD completas, manipular fluxos de dados, realizar migrações de banco de dados (MySQL) e aplicar boas práticas de desenvolvimento web para criar uma aplicação escalável e segura.

## 🛠 Tecnologias Principais
* **Back-end:** PHP 8.x, Laravel Framework
* **Banco de Dados:** MySQL
* **Frontend:** HTML5, CSS3 (Bootstrap)


## 📦 Como Instalar e Executar
Siga este passo a passo detalhado para rodar o projeto em sua máquina:

1. **Pré-requisitos:**
   - Ter o PHP e Composer instalados.
   - Ter um servidor MySQL (Laragon).

2. **Clone o repositório:**
   ```bash
   git clone https://github.com/seu-usuario/nome-do-projeto.git
   cd nome-do-projeto

```

3. **Instale as dependências:**
```bash
composer install

```


4. **Configure o ambiente:**
```bash
cp .env.example .env
php artisan key:generate

```


*Edite o arquivo `.env` com as configurações do seu banco de dados.*
5. **Execute as migrações:**
```bash
php artisan migrate

```


6. **Inicie o servidor:**
```bash
php artisan serve

```



## ⚙️ Principais Funcionalidades

* [x] Autenticação de Usuários
* [x] CRUD completo (Create, Read, Update, Delete)




Feito com dedicação por **Elaine Silva**.
[LinkedIn](https://www.linkedin.com/in/elaine-barbosa-49a946369)