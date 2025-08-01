# Makefile para automação do projeto Desafio
# Laravel 11 + Vue 3 + Docker

.DEFAULT_GOAL := help
SHELL := /bin/bash

# Cores para output
GREEN  := $(shell tput -Txterm setaf 2)
YELLOW := $(shell tput -Txterm setaf 3)
BLUE   := $(shell tput -Txterm setaf 4)
RESET  := $(shell tput -Txterm sgr0)

## 🚀 Comandos de Setup
.PHONY: setup
setup: ## Setup completo do projeto
	@echo "$(BLUE)🏢 Iniciando setup do Desafio...$(RESET)"
	@chmod +x setup.sh
	@./setup.sh

.PHONY: install
install: ## Instalar dependências
	@echo "$(YELLOW)📥 Instalando dependências...$(RESET)"
	docker compose exec app composer install --no-interaction
	docker compose exec frontend npm install

## 🐳 Comandos Docker
.PHONY: build
build: ## Build dos containers
	@echo "$(YELLOW)🔨 Building containers...$(RESET)"
	docker compose build --no-cache

.PHONY: up
up: ## Subir containers
	@echo "$(GREEN)🚀 Starting containers...$(RESET)"
	docker compose up -d

.PHONY: down
down: ## Parar containers
	@echo "$(YELLOW)🛑 Stopping containers...$(RESET)"
	docker compose down

.PHONY: restart
restart: down up ## Reiniciar containers

.PHONY: logs
logs: ## Ver logs dos containers
	docker compose logs -f

.PHONY: ps
ps: ## Status dos containers
	docker compose ps

.PHONY: clean
clean: ## Limpar containers e volumes
	@echo "$(YELLOW)🧹 Cleaning up...$(RESET)"
	docker compose down -v --remove-orphans
	docker system prune -f

## 🔧 Comandos Laravel
.PHONY: migrate
migrate: ## Executar migrações
	@echo "$(BLUE)🗄️ Running migrations...$(RESET)"
	docker compose exec app php artisan migrate

.PHONY: migrate-fresh
migrate-fresh: ## Resetar e executar migrações
	@echo "$(YELLOW)🔄 Fresh migrations with seed...$(RESET)"
	docker compose exec app php artisan migrate:fresh --seed

.PHONY: seed
seed: ## Executar seeders
	@echo "$(BLUE)🌱 Seeding database...$(RESET)"
	docker compose exec app php artisan db:seed

.PHONY: cache-clear
cache-clear: ## Limpar caches
	@echo "$(YELLOW)🧹 Clearing caches...$(RESET)"
	docker compose exec app php artisan cache:clear
	docker compose exec app php artisan config:clear
	docker compose exec app php artisan view:clear

.PHONY: optimize
optimize: ## Otimizar aplicação
	@echo "$(GREEN)⚡ Optimizing application...$(RESET)"
	docker compose exec app php artisan config:cache
	docker compose exec app php artisan view:cache
	docker compose exec app php artisan route:cache

## 🧪 Comandos de Teste
.PHONY: test
test: ## Executar todos os testes
	@echo "$(BLUE)🧪 Running all tests...$(RESET)"
	docker compose exec app php artisan test

.PHONY: test-unit
test-unit: ## Executar testes unitários
	@echo "$(BLUE)🔬 Running unit tests...$(RESET)"
	docker compose exec app php artisan test --testsuite=Unit

.PHONY: test-feature
test-feature: ## Executar testes de feature
	@echo "$(BLUE)🎯 Running feature tests...$(RESET)"
	docker compose exec app php artisan test --testsuite=Feature

.PHONY: coverage
coverage: ## Gerar relatório de cobertura
	@echo "$(BLUE)📊 Generating coverage report...$(RESET)"
	docker compose exec app php artisan test --coverage --min=80

.PHONY: stan
stan: ## Executar PHPStan
	@echo "$(BLUE)🔍 Running PHPStan analysis...$(RESET)"
	docker compose exec app ./vendor/bin/phpstan analyse

## 🔧 Comandos de Desenvolvimento
.PHONY: shell-app
shell-app: ## Acessar shell do container Laravel
	docker compose exec app bash

.PHONY: shell-frontend
shell-frontend: ## Acessar shell do container Vue
	docker compose exec frontend sh

.PHONY: shell-db
shell-db: ## Acessar MySQL
	docker compose exec db mysql -u desafio -pdesafio123 desafio

.PHONY: tinker
tinker: ## Laravel Tinker
	docker compose exec app php artisan tinker

## 🎯 Comandos Úteis
.PHONY: fresh
fresh: clean build up migrate-fresh ## Setup limpo completo

.PHONY: dev
dev: up logs ## Modo desenvolvimento com logs

## ❓ Ajuda
.PHONY: help
help: ## Mostrar esta ajuda
	@echo "$(BLUE)🏢 Desafio - Sistema de Departamentos e Itens$(RESET)"
	@echo "$(YELLOW)Laravel 11 + Vue 3 + Docker$(RESET)"
	@echo ""
	@echo "$(GREEN)Comandos disponíveis:$(RESET)"
	@awk 'BEGIN {FS = ":.*?## "} /^[a-zA-Z_-]+:.*?## / {printf "  $(YELLOW)%-20s$(RESET) %s\n", $$1, $$2}' $(MAKEFILE_LIST)
	@echo ""
	@echo "$(BLUE)Exemplos de uso:$(RESET)"
	@echo "  make setup          # Setup inicial completo"
	@echo "  make dev            # Modo desenvolvimento"
	@echo "  make test           # Executar testes"
	@echo "  make fresh          # Reset completo"
	@echo ""
	@echo "$(GREEN)URLs importantes:$(RESET)"
	@echo "  Frontend: http://localhost:3000"
	@echo "  Backend:  http://localhost:8000"
	@echo "  API:      http://localhost:8000/api"
	@echo ""
	docker compose exec frontend npm install

frontend-build:
	docker compose exec frontend npm run build

frontend-dev:
	docker compose exec frontend npm run dev

# Setup command
setup:
	chmod +x setup.sh
	./setup.sh
