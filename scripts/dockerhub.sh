#!/bin/bash

DOCKER_USER="seuusuario"
IMAGE_NAME="jogos-multiplayer-manager"
TAG="latest"

echo "Realizando build da imagem..."

docker build -t $DOCKER_USER/$IMAGE_NAME:$TAG .

echo ""
echo "Fazendo login no DockerHub..."
docker login

echo ""
echo "Enviando imagem para o DockerHub..."
docker push $DOCKER_USER/$IMAGE_NAME:$TAG

echo ""
echo "Imagem enviada:"
echo "$DOCKER_USER/$IMAGE_NAME:$TAG"