APLICAÇÃO PHP + MYSQL COM DOCKER COMPOSE

Este projeto consiste em uma aplicação simples em PHP que permite cadastrar usuários (nome e e-mail) e armazenar os dados em um banco de dados MySQL.
A aplicação utiliza Docker Compose para orquestrar os containers de PHP (com Apache) e MySQL.
Também há uma página que lista os cadastros realizados.

ESTRUTURA DO PROJETO

php-mysql-app/
│
├── docker-compose.yml -> Define os containers do PHP e do MySQL
├── Dockerfile -> Cria a imagem PHP com Apache e extensões necessárias
├── init.sql -> Script SQL para criar o banco de dados e a tabela
│
└── src/
├── index.php -> Página principal com formulário de cadastro
├── process.php -> Recebe e insere os dados no banco de dados
├── listas.php -> Exibe os usuários cadastrados
└── style.css -> Arquivo de estilo para o layout da aplicação

COMO EXECUTAR O PROJETO

Certifique-se de ter o Docker e o Docker Compose instalados na sua máquina.

Dentro da pasta do projeto, execute o comando:
docker-compose up --build

O Docker irá construir e iniciar os seguintes containers:

web: executa o servidor PHP 8.1 com Apache

db: executa o servidor MySQL 8.0

ACESSO AO SISTEMA

Aplicação PHP: http://localhost:8080

Banco de dados MySQL: porta local 3307 (acesso opcional)

BANCO DE DADOS

O arquivo init.sql é executado automaticamente ao iniciar o container do MySQL.
Ele cria o banco de dados “userdb” e a tabela “usuarios”.

Estrutura básica do banco:

CREATE DATABASE IF NOT EXISTS userdb;
USE userdb;

CREATE TABLE IF NOT EXISTS usuarios (
id INT AUTO_INCREMENT PRIMARY KEY,
nome VARCHAR(100) NOT NULL,
email VARCHAR(100) NOT NULL
);

FUNCIONALIDADES

Cadastro de usuários com nome e e-mail

Armazenamento dos dados em MySQL

Listagem dos usuários cadastrados

Interface moderna e de fácil navegação

Totalmente executável dentro de containers Docker

TECNOLOGIAS UTILIZADAS

PHP 8.1
MySQL 8.0
Apache
Docker e Docker Compose
HTML e CSS

COMANDOS ÚTEIS

Recriar containers do zero:
docker-compose down -v
docker-compose up --build

Acessar o MySQL dentro do container:
docker exec -it php-mysql-app-db-1 mysql -uuser -ppassword userdb

AUTOR

Desenvolvido por Igor Oliveira
Projeto com fins educativos, demonstrando o uso prático de PHP, MySQL e Docker.
Objetivo: consolidar o aprendizado de containers e integração de aplicações web com banco de dados.

LICENÇA

Este projeto é livre para uso e modificação para fins de estudo e aprendizado.