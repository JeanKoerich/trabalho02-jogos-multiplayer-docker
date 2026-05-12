# Jogos Multiplayer Manager

## Descrição

O Jogos Multiplayer Manager é uma aplicação web simples desenvolvida para o Trabalho 02 da disciplina de Cloud Computing.

O projeto mantém relação com o Trabalho 01, que tinha como tema um Servidor de Jogos Multiplayer com Pong Online na AWS. Nesta segunda etapa, a proposta foi adaptar o tema para uma aplicação multicontainer utilizando Docker e Docker Compose.

A aplicação permite cadastrar jogadores e registrar partidas de Pong Online, armazenando os dados em um banco PostgreSQL executado em container separado.

## Tecnologias utilizadas

- PHP 8.2
- Apache
- PostgreSQL 16
- HTML
- CSS
- Docker
- Docker Compose

## Arquitetura

O projeto utiliza dois containers principais:

- app: container da aplicação PHP com Apache
- db: container do banco PostgreSQL

A comunicação entre os containers é feita por uma rede Docker criada pelo Docker Compose.

O banco de dados utiliza volume Docker para garantir persistência dos dados após reinicialização dos containers.

## Estrutura do projeto

```text
projeto/
├── app/
│   ├── conexao.php
│   ├── index.php
│   └── style.css
├── sql/
│   └── init.sql
├── scripts/
│   ├── rodar.sh
│   ├── parar.sh
│   ├── limpar.sh
│   └── dockerhub.sh
├── evidencias/
├── Dockerfile
├── docker-compose.yml
├── .env
└── README.md