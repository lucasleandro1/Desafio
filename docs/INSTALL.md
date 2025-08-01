# 🚀 Guia de Instalação - Desafio

Este guia apresenta várias formas de instalar e executar o projeto **Desafio** em diferentes ambientes.

## 📋 Pré-requisitos

### Obrigatórios
- **Docker** 20.10+ e **Docker Compose** 2.0+
- **Git** para clonar o repositório
- **WSL2** (para Windows)

### Opcionais (para desenvolvimento)
- **PHP 8.3+** (apenas se executar fora do Docker)
- **Composer** (apenas se executar fora do Docker)
- **Node.js 18+** e **npm** (apenas se executar fora do Docker)
- **MySQL 8.0+** (apenas se executar fora do Docker)

---

## 🎯 Instalação Rápida (Recomendada)

### 1. Clone o Repositório

```bash
git clone https://github.com/lucasleandro1/Desafio.git
cd Desafio
```

### 2. Execute o Script de Setup

#### Linux/macOS:
```bash
chmod +x setup.sh
./setup.sh
```

#### Windows (WSL):
```bash
wsl ./setup.sh
```

#### Usando Make:
```bash
make setup
```

### 3. Acesse a Aplicação

- **Frontend**: http://localhost:3000
- **Backend**: http://localhost:8000
- **API**: http://localhost:8000/api

---

## 🛠 Instalação Manual

### 1. Preparar Ambiente

```bash
# Clone o repositório
git clone https://github.com/lucasleandro1/Desafio.git
cd Desafio

# Copie o arquivo de configuração
cp backend/.env.example backend/.env
```

### 2. Configurar Variáveis de Ambiente

Edite o arquivo `backend/.env`:

```env
APP_NAME="Desafio"
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=desafio
DB_USERNAME=desafio
DB_PASSWORD=desafio123

FRONTEND_URL=http://localhost:3000
```

### 3. Build e Start dos Containers

```bash
# Build das imagens
docker-compose build

# Iniciar containers
docker-compose up -d

# Verificar se estão rodando
docker-compose ps
```

### 4. Configurar Backend

```bash
# Instalar dependências
docker-compose exec app composer install

# Gerar chave da aplicação
docker-compose exec app php artisan key:generate

# Aguardar banco estar pronto
sleep 30

# Executar migrações
docker-compose exec app php artisan migrate

# Popular banco com dados de teste
docker-compose exec app php artisan db:seed
```

### 5. Configurar Frontend

```bash
# Instalar dependências
docker-compose exec frontend npm install

# O Vite dev server iniciará automaticamente
```

### 6. Verificar Instalação

```bash
# Testar API
curl http://localhost:8000/api/health

# Testar Frontend
curl http://localhost:3000

# Executar testes
docker-compose exec app php artisan test
```

---

## 🐳 Instalação com Docker Apenas

Se você quer usar apenas Docker sem o script:

```bash
# Clone e entre no diretório
git clone https://github.com/lucasleandro1/Desafio.git
cd Desafio

# Configure .env
cp backend/.env.example backend/.env

# Uma linha para subir tudo
docker-compose up -d --build

# Configure backend
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
docker-compose exec app php artisan migrate --seed

# Configure frontend
docker-compose exec frontend npm install
```

---

## 💻 Instalação para Desenvolvimento Local

### Pré-requisitos Locais
- PHP 8.3+
- Composer
- Node.js 18+
- MySQL 8.0+

### 1. Backend (Laravel)

```bash
# Entre na pasta backend
cd backend

# Instale dependências
composer install

# Configure .env
cp .env.example .env

# Gere a chave
php artisan key:generate

# Configure banco no .env:
# DB_HOST=localhost
# DB_PORT=3306
# DB_DATABASE=desafio
# DB_USERNAME=root
# DB_PASSWORD=

# Execute migrações
php artisan migrate --seed

# Inicie servidor
php artisan serve --port=8000
```

### 2. Frontend (Vue 3)

```bash
# Em outro terminal, entre na pasta frontend
cd frontend

# Instale dependências
npm install

# Inicie dev server
npm run dev
```

### 3. Banco de Dados Local

```sql
-- Criar banco
CREATE DATABASE desafio CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Criar usuário (opcional)
CREATE USER 'desafio'@'localhost' IDENTIFIED BY 'desafio123';
GRANT ALL PRIVILEGES ON desafio.* TO 'desafio'@'localhost';
FLUSH PRIVILEGES;
```

---

## 🔧 Configurações Avançadas

### Portas Personalizadas

Edite o `docker-compose.yml`:

```yaml
services:
  app:
    ports:
      - "8080:80"  # Mude de 8000 para 8080
  
  frontend:
    ports:
      - "3001:3000"  # Mude de 3000 para 3001
  
  db:
    ports:
      - "3307:3306"  # Mude de 3306 para 3307
```

### Configurar HTTPS Local

1. Gere certificados SSL:
```bash
mkdir ssl
openssl req -x509 -nodes -days 365 -newkey rsa:2048 \
  -keyout ssl/key.pem -out ssl/cert.pem
```

2. Configure nginx para HTTPS no `docker/nginx/nginx.conf`

### Configurar Banco de Dados Externo

No `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=seu-servidor-mysql.com
DB_PORT=3306
DB_DATABASE=desafio_prod
DB_USERNAME=usuario_prod
DB_PASSWORD=senha_segura
```

---

## 🧪 Verificação da Instalação

### 1. Testes Automáticos

```bash
# Todos os testes
make test

# Apenas unitários
make test-unit

# Apenas feature
make test-feature

# Com cobertura
make coverage
```

### 2. Verificação Manual

```bash
# Status dos containers
docker-compose ps

# Logs
docker-compose logs

# Health check
curl http://localhost:8000/api/health

# Teste frontend
curl http://localhost:3000
```

### 3. Análise de Código

```bash
# PHPStan
make stan

# Lint frontend
docker-compose exec frontend npm run lint
```

---

## 🚨 Solução de Problemas

### Problema: Porta já em uso

```bash
# Verificar processos na porta
lsof -i :8000
lsof -i :3000
lsof -i :3306

# Parar containers existentes
docker-compose down
```

### Problema: Permissões (Linux)

```bash
# Ajustar permissões
sudo chown -R $USER:$USER .
chmod -R 755 backend/storage
chmod -R 755 backend/bootstrap/cache
```

### Problema: Banco não conecta

```bash
# Verificar se MySQL está rodando
docker-compose exec db mysql -u desafio -pdesafio123 -e "SELECT 1"

# Recriar containers do banco
docker-compose down
docker volume rm desafio_mysql_data
docker-compose up -d
```

### Problema: Node modules (Frontend)

```bash
# Limpar cache npm
docker-compose exec frontend npm cache clean --force
docker-compose exec frontend rm -rf node_modules package-lock.json
docker-compose exec frontend npm install
```

### Problema: Composer (Backend)

```bash
# Limpar cache composer
docker-compose exec app composer clear-cache
docker-compose exec app rm -rf vendor composer.lock
docker-compose exec app composer install
```

---

## 🔄 Atualizações

### Atualizar o Projeto

```bash
# Puxar últimas mudanças
git pull origin main

# Rebuild containers se necessário
docker-compose build --no-cache

# Atualizar dependências
make install

# Executar novas migrações
make migrate

# Executar testes
make test
```

### Backup Antes de Atualizar

```bash
# Backup do banco
make db-backup

# Backup dos arquivos de configuração
cp backend/.env backend/.env.backup
```

---

## 📊 Monitoramento

### Logs em Tempo Real

```bash
# Todos os serviços
docker-compose logs -f

# Apenas Laravel
docker-compose logs -f app

# Apenas Vue
docker-compose logs -f frontend

# Apenas MySQL
docker-compose logs -f db
```

### Métricas dos Containers

```bash
# Uso de recursos
docker stats

# Status detalhado
make stats
```

---

## ⚡ Comandos Úteis

```bash
# Setup completo
make setup

# Desenvolvimento
make dev

# Reset completo
make fresh

# Limpeza
make clean

# Ver ajuda
make help
```

---

## 🆘 Suporte

Se você encontrar problemas durante a instalação:

1. **Verifique os logs**: `docker-compose logs`
2. **Consulte este guia**: Seção de solução de problemas
3. **Reporte bugs**: Abra uma issue no GitHub
4. **Documentação**: Consulte `docs/API.md` para detalhes da API

---

## ✅ Checklist de Instalação

- [ ] Docker e Docker Compose instalados
- [ ] Repositório clonado
- [ ] Arquivo `.env` configurado
- [ ] Containers buildados e rodando
- [ ] Dependências instaladas (Composer + npm)
- [ ] Banco de dados migrado e populado
- [ ] Testes passando
- [ ] API respondendo em localhost:8000
- [ ] Frontend respondendo em localhost:3000

🎉 **Parabéns! Seu ambiente está pronto para desenvolvimento!**
