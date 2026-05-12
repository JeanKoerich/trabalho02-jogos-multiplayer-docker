#!/bin/bash

echo "Parando containers e removendo volumes..."
echo "Atenção: isso apaga os dados salvos no banco."

docker compose down -v

echo ""
echo "Volumes atuais:"
docker volume ls