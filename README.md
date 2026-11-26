📅 AgendaPro

Sistema Inteligente de Gerenciamento de Contatos

<p align="center">

Organize seus contatos. Simplifique sua rotina.

Uma aplicação web desenvolvida para facilitar o cadastro, a organização e o gerenciamento de contatos pessoais e profissionais.

</p>

👨‍🎓 1. Identificação do aluno

Informação

Dados

Número do aluno

1°

Nome completo

Álvaro Carvalho Pessoa

📌 2. Sobre o projeto

O AgendaPro é um sistema web desenvolvido para oferecer uma maneira prática e organizada de administrar contatos.

A plataforma permite cadastrar informações, adicionar fotografias, separar contatos por categorias e gerar relatórios em PDF, proporcionando mais facilidade no gerenciamento das informações.

✨ Funcionalidades implementadas

🔐 Autenticação: cadastro, login e recuperação de senha.

👥 Gestão de usuários: controle administrativo e aprovação de contas.

📇 Gerenciamento de contatos: cadastro, edição, consulta e exclusão.

🏷️ Categorias: organização entre Pessoal, Trabalho e Outros.

🖼️ Fotos: possibilidade de adicionar imagens aos contatos.

🔎 Pesquisa: localização de contatos por nome ou e-mail.

📄 Exportação PDF: geração de relatórios da agenda.

📊 Painel de controle: resumo e estatísticas dos contatos.

⚙️ Perfil: edição das informações da conta.

📱 Interface responsiva: adaptação para diferentes tamanhos de tela.

🛠️ 3. Tecnologias utilizadas

Tecnologia

Aplicação

PHP 8.2

Linguagem do backend

Laravel 12

Framework principal

MySQL

Banco de dados

HTML5

Estrutura das páginas

Tailwind CSS 3

Estilização

JavaScript

Interatividade

Alpine.js

Componentes interativos

Vite

Compilação dos arquivos

Laravel Breeze

Sistema de autenticação

DOMPDF

Geração de arquivos PDF

🚀 4. Como executar o projeto

📋 Pré-requisitos

Antes de iniciar, é necessário possuir:

PHP 8.2 ou superior;

Composer;

Node.js e NPM;

MySQL;

XAMPP ou outro ambiente de servidor local.

💻 Instalação

1. Clonar o repositório

git clone URL_DO_REPOSITORIO

2. Acessar a pasta

cd agendapro

3. Instalar as dependências

composer install

4. Configurar o ambiente

Copie o arquivo .env.example, renomeie a cópia para .env e configure os dados de conexão com o banco de dados MySQL.

5. Gerar a chave da aplicação

php artisan key:generate

6. Configurar o banco de dados MySQL

Abra o arquivo `.env`, localizado na raiz do projeto, e configure a conexão com o banco de dados.

Para o AgendaPro, utilize:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=agendapro
DB_USERNAME=root
DB_PASSWORD=

Descrição das configurações:

- `DB_CONNECTION`: tipo de banco de dados utilizado.
- `DB_HOST`: endereço do servidor MySQL.
- `DB_PORT`: porta de conexão do MySQL.
- `DB_DATABASE`: nome do banco de dados (`agendapro`).
- `DB_USERNAME`: usuário de acesso ao banco.
- `DB_PASSWORD`: senha configurada no ambiente local.

No XAMPP, o usuário padrão costuma ser `root` e a senha pode ficar vazia, caso não tenha sido alterada.

Depois, abra o phpMyAdmin, crie o banco de dados com o nome `agendapro` e execute as migrações na próxima etapa.
7. Executar as migrações e os dados iniciais

php artisan migrate --seed

8. Instalar as dependências do frontend

npm install

9. Compilar os arquivos

npm run build

10. Criar o link de armazenamento

php artisan storage:link

11. Iniciar o servidor

php artisan serve

🌐 Acessar a aplicação

Após iniciar o servidor, acesse:

http://127.0.0.1:8000

📂 5. Estrutura do projeto

O AgendaPro utiliza a estrutura MVC do Laravel:

Models: gerenciamento dos dados e relacionamento com o banco.

Views: páginas e componentes da interface.

Controllers: processamento das requisições e regras da aplicação.

Routes: definição das rotas do sistema.

Migrations: estruturação das tabelas do banco de dados.

📌 Informações finais

Projeto: AgendaPro
Framework: Laravel 12
Banco de dados: MySQL
Finalidade: Gerenciamento de contatos pessoais e profissionais.

<p align="center">

📅 AgendaPro

Organização inteligente para o seu dia a dia.

Desenvolvido com Laravel e MySQL.

</p>
