AgendaPro – Sistema de Gerenciamento de Contatos

1. Identificação do aluno

Número do aluno: 1°

Nome completo: Álvaro Carvalho Pessoa

2. Descrição do projeto

O AgendaPro é um sistema web desenvolvido para facilitar o cadastro, a organização e o gerenciamento de contatos pessoais e profissionais.

Funcionalidades implementadas

Cadastro e autenticação de usuários.

Aprovação de contas pelo administrador.

Gerenciamento de usuários com acesso administrativo.

Cadastro, edição, visualização e exclusão de contatos.

Organização dos contatos por categorias: Pessoal, Trabalho e Outros.

Adição de fotos aos contatos.

Pesquisa de contatos por nome ou e-mail.

Exportação de contatos em PDF.

Painel de controle com resumo e estatísticas da agenda.

Edição do perfil do usuário.

Interface responsiva e personalizada.

3. Tecnologias utilizadas

PHP 8.2: linguagem de programação utilizada no backend.

Laravel 12: framework utilizado no desenvolvimento da aplicação.

MySQL: banco de dados.

HTML5: estrutura das páginas.

Tailwind CSS 3: estilização e criação da interface.

JavaScript: funcionalidades interativas.

Alpine.js: interações na interface.

Vite: compilação dos arquivos CSS e JavaScript.

Laravel Breeze: autenticação de usuários.

DOMPDF: geração de relatórios em PDF.

4. Como executar o projeto

Pré-requisitos

PHP 8.2 ou superior.

Composer.

Node.js e NPM.

MySQL.

XAMPP ou outro ambiente de servidor local.

Passo a passo

1. Clonar o repositório

git clone URL_DO_REPOSITORIO

2. Entrar na pasta do projeto

cd agendapro

3. Instalar as dependências do PHP

composer install

4. Criar o arquivo de ambiente

Copie o arquivo .env.example e renomeie a cópia para .env.

5. Gerar a chave da aplicação

php artisan key:generate

6. Configurar o banco de dados

Crie um banco de dados chamado agendapro no MySQL e configure as informações de conexão no arquivo .env.

7. Executar as migrações

php artisan migrate --seed

8. Instalar as dependências do frontend

npm install

9. Compilar os arquivos

npm run build

10. Criar o link para armazenamento de imagens

php artisan storage:link

11. Iniciar o servidor

php artisan serve

Acesse o endereço:

http://127.0.0.1:8000

Projeto: AgendaPro
Desenvolvido com Laravel e MySQL.
