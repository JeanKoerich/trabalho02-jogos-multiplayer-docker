#!/bin/bash

echo "Subindo os containers do projeto Jogos Multiplayer Manager..."

docker compose up -d --build

echo ""
echo "Containers em execução:"
docker ps

echo ""
echo "Aplicação disponível em:"
echo "http://localhost:8080"