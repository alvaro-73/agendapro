# 📅 AgendaPro
## Sistema Inteligente de Gerenciamento de Contatos

<div align="center">

### Organize seus contatos. Simplifique sua rotina.

Uma aplicação web desenvolvida para facilitar o cadastro, a organização e o gerenciamento de contatos pessoais e profissionais.

</div>

---

# 👨‍🎓 01. Identificação do Aluno

| Informação | Dados |
|:---|:---|
| **Número do aluno** | 1º |
| **Nome completo** | Álvaro Carvalho Pessoa |

---

# 📌 02. Sobre o Projeto

O **AgendaPro** é um sistema web desenvolvido para oferecer uma maneira prática e organizada de administrar contatos pessoais e profissionais.

A plataforma permite cadastrar informações, adicionar fotografias, separar contatos por categorias e gerar relatórios em PDF, proporcionando mais facilidade no gerenciamento das informações.

## ✨ Funcionalidades Implementadas

| Funcionalidade | Descrição |
|:---|:---|
| 🔐 **Autenticação** | Cadastro, login e recuperação de senha. |
| 👥 **Gestão de usuários** | Controle administrativo e aprovação de contas. |
| 📇 **Gerenciamento de contatos** | Cadastro, edição, consulta e exclusão. |
| 🏷️ **Categorias** | Organização entre Pessoal, Trabalho e Outros. |
| 🖼️ **Fotos** | Possibilidade de adicionar imagens aos contatos. |
| 🔎 **Pesquisa** | Localização de contatos por nome ou e-mail. |
| 📄 **Exportação PDF** | Geração de relatórios da agenda. |
| 📊 **Painel de controle** | Resumo e estatísticas dos contatos. |
| ⚙️ **Perfil** | Edição das informações da conta. |
| 📱 **Interface responsiva** | Adaptação para diferentes tamanhos de tela. |

---

# 🛠️ 03. Tecnologias Utilizadas

As seguintes tecnologias foram utilizadas no desenvolvimento do AgendaPro:

| Tecnologia | Aplicação |
|:---|:---|
| **PHP 8.2** | Linguagem do backend |
| **Laravel 12** | Framework principal |
| **MySQL** | Banco de dados |
| **HTML5** | Estrutura das páginas |
| **Tailwind CSS 3** | Estilização |
| **JavaScript** | Interatividade |
| **Alpine.js** | Componentes interativos |
| **Vite** | Compilação dos arquivos |
| **Laravel Breeze** | Sistema de autenticação |
| **DOMPDF** | Geração de arquivos PDF |

---

# 🚀 04. Como Executar o Projeto

## 📋 Pré-requisitos

Antes de iniciar, é necessário possuir os seguintes programas instalados:

- PHP 8.2 ou superior;
- Composer 2.8 ou superior;
- Node.js 20 ou superior;
- NPM;
- MySQL ou MariaDB;
- XAMPP ou outro ambiente de servidor local;
- Git.

## 💻 Instalação

### 1. Clonar o repositório

Abra o terminal e execute:

```bash
git clone URL_DO_REPOSITORIO
```

### 2. Acessar a pasta do projeto

```bash
cd agendapro
```

### 3. Instalar as dependências do PHP

```bash
composer install
```

### 4. Configurar o ambiente

Na raiz do projeto, copie o arquivo `.env.example` e crie uma cópia chamada `.env`.

Em seguida, abra o arquivo `.env` e configure as variáveis de ambiente necessárias.

### 5. Gerar a chave da aplicação

```bash
php artisan key:generate
```

### 6. Configurar o banco de dados MySQL

Abra o arquivo `.env`, localizado na raiz do projeto, e configure a conexão com o banco de dados:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agendapro
DB_USERNAME=root
DB_PASSWORD=
```

**Descrição das configurações:**

- `DB_CONNECTION`: tipo de banco de dados utilizado.
- `DB_HOST`: endereço do servidor MySQL.
- `DB_PORT`: porta de conexão do MySQL.
- `DB_DATABASE`: nome do banco de dados.
- `DB_USERNAME`: usuário de acesso ao banco.
- `DB_PASSWORD`: senha configurada no ambiente local.

> **Observação:** No XAMPP, o usuário padrão costuma ser `root` e a senha pode ficar vazia, caso não tenha sido alterada.

Depois, abra o **phpMyAdmin** e crie um banco de dados com o nome `agendapro`.

### 7. Executar as migrações e os dados iniciais

Com o banco de dados criado e configurado, execute:

```bash
php artisan migrate --seed
```

### 8. Instalar as dependências do frontend

```bash
npm install
```

### 9. Compilar os arquivos do frontend

```bash
npm run build
```

### 10. Criar o link de armazenamento

```bash
php artisan storage:link
```

### 11. Iniciar o servidor

```bash
php artisan serve
```

---

# 🌐 05. Acessar a Aplicação

Após iniciar o servidor, abra o navegador e acesse:

<div align="center">

### 🔗 [http://127.0.0.1:8000](http://127.0.0.1:8000)

</div>

---

# 📂 06. Estrutura do Projeto

O AgendaPro utiliza a arquitetura **MVC (Model-View-Controller)** do Laravel, responsável por organizar e separar as responsabilidades da aplicação.

| Estrutura | Responsabilidade |
|:---|:---|
| **Models** | Gerenciamento dos dados e relacionamentos com o banco. |
| **Views** | Páginas e componentes da interface. |
| **Controllers** | Processamento das requisições e regras da aplicação. |
| **Routes** | Definição das rotas do sistema. |
| **Migrations** | Estruturação das tabelas do banco de dados. |

---

# 📌 07. Informações Finais

| Informação | Descrição |
|:---|:---|
| **Projeto** | AgendaPro |
| **Framework** | Laravel 12 |
| **Banco de dados** | MySQL |
| **Finalidade** | Gerenciamento de contatos pessoais e profissionais |

---

<div align="center">

# 📅 AgendaPro

### Organização inteligente para o seu dia a dia.

**Desenvolvido com Laravel e MySQL.**

</div>
