#!/bin/bash

# Script de instalação automatizada do projeto Desafio
# Desenvolvido para Linux/macOS/WSL

set -e

# Cores para output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Função para logging
log() {
    echo -e "${GREEN}[INFO]${NC} $1"
}

warn() {
    echo -e "${YELLOW}[WARN]${NC} $1"
}

error() {
    echo -e "${RED}[ERROR]${NC} $1"
    exit 1
}

# Banner
echo -e "${BLUE}"
echo "╔═══════════════════════════════════════════════════════════════╗"
echo "║                    🏢 DESAFIO SETUP                           ║"
echo "║           Sistema de Departamentos e Itens                   ║"
echo "║                                                               ║"
echo "║  Laravel 11 + Vue 3 + Docker                                ║"
echo "╚═══════════════════════════════════════════════════════════════╝"
echo -e "${NC}"

# Verificar se Docker está instalado
if ! command -v docker &> /dev/null; then
    error "Docker não está instalado. Por favor, instale o Docker primeiro."
fi

if ! docker compose version &> /dev/null; then
    error "Docker Compose não está instalado. Por favor, instale o Docker Compose primeiro."
fi

log "Docker e Docker Compose encontrados!"

# Parar containers existentes
log "Parando containers existentes..."
docker compose down --remove-orphans 2>/dev/null || true

# Criar arquivo .env se não existir
if [ ! -f "backend/.env" ]; then
    log "Criando arquivo de configuração .env..."
    cp backend/.env.example backend/.env
    log "Arquivo .env criado com sucesso!"
else
    log "Arquivo .env já existe, mantendo configurações atuais."
fi

# Build dos containers
log "Construindo containers Docker..."
docker compose build --no-cache

# Subir containers
log "Iniciando containers..."
docker compose up -d

# Aguardar containers estarem prontos
log "Aguardando containers iniciarem..."
sleep 30

# Instalar dependências do backend
log "Instalando dependências do Laravel..."
docker compose exec -T app composer install --no-interaction --prefer-dist --optimize-autoloader

# Gerar chave da aplicação se necessário
log "Gerando chave da aplicação..."
docker compose exec -T app php artisan key:generate --ansi

# Executar migrações
log "Executando migrações do banco de dados..."
docker compose exec -T app php artisan migrate --force

# Executar seeders
log "Populando banco de dados com dados iniciais..."
docker compose exec -T app php artisan db:seed --force

# Instalar dependências do frontend
log "Instalando dependências do Vue.js..."
docker compose exec -T frontend npm install

# Limpar caches
log "Limpando caches..."
docker compose exec -T app php artisan config:clear
docker compose exec -T app php artisan cache:clear

# Mostrar status dos containers
log "Status dos containers:"
docker compose ps

echo ""
echo -e "${GREEN}╔═══════════════════════════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║                    🎉 INSTALAÇÃO CONCLUÍDA!                   ║${NC}"
echo -e "${GREEN}╚═══════════════════════════════════════════════════════════════╝${NC}"
echo ""
echo -e "${BLUE}📚 URLs de Acesso:${NC}"
echo -e "   Frontend (Vue 3):  ${YELLOW}http://localhost:3000${NC}"
echo -e "   Backend (Laravel): ${YELLOW}http://localhost:8000${NC}"
echo -e "   API Health:        ${YELLOW}http://localhost:8000/api/health${NC}"
echo ""
echo -e "${BLUE}🔧 Comandos Úteis:${NC}"
echo -e "   Ver logs:           ${YELLOW}docker-compose logs -f${NC}"
echo -e "   Parar containers:   ${YELLOW}docker-compose down${NC}"
echo -e "   Reiniciar:          ${YELLOW}docker-compose restart${NC}"
echo -e "   Executar testes:    ${YELLOW}docker-compose exec app php artisan test${NC}"
echo ""
echo -e "${GREEN}✨ Pronto para usar! Acesse http://localhost:3000${NC}"
echo ""
echo -e "${GREEN}🗄️ Database: localhost:3306${NC}"
echo ""
echo -e "${YELLOW}📝 Available commands:${NC}"
echo "  make test    - Run backend tests"
echo "  make stan    - Run PHPStan analysis"
echo "  make down    - Stop all containers"
echo "  make logs    - View logs"
