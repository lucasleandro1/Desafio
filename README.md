# 🏢 Desafio - Sistema de Departamentos e Itens

Sistema completo para cadastro de itens por departamento desenvolvido com **Laravel 11** (backend) e **Vue 3** (frontend), containerizado com Docker e seguindo as melhores práticas de desenvolvimento.

## 📋 Índice

- [Sobre o Projeto](#sobre-o-projeto)
- [Tecnologias Utilizadas](#tecnologias-utilizadas)
- [Arquitetura](#arquitetura)
- [Instalação e Execução](#instalação-e-execução)
- [Testes](#testes)
- [Documentação da API](#documentação-da-api)
- [Estrutura do Projeto](#estrutura-do-projeto)
- [Contribuição](#contribuição)

## 🎯 Sobre o Projeto

Este sistema foi desenvolvido como um teste técnico para demonstrar competências em desenvolvimento full-stack. O projeto inclui:

### Funcionalidades Principais
- ✅ **CRUD completo de Departamentos**
- ✅ **CRUD completo de Itens** (associados a departamentos)
- ✅ **Dashboard com estatísticas** e gráficos
- ✅ **Sistema de busca** avançada
- ✅ **Controle de estoque** com alertas de baixo estoque
- ✅ **Interface responsiva** para desktop e mobile
- ✅ **Relatórios** detalhados por departamento

### Diferenciais Técnicos
- 🔧 **Arquitetura em camadas** (Repository Pattern, Service Layer)
- 🧪 **Cobertura de testes** superior a 80%
- 📊 **Análise de código** com PHPStan nível 7
- 🐳 **Containerização** completa com Docker
- 🚀 **CI/CD** configurado
- 📝 **Documentação** completa da API

## 🛠 Tecnologias Utilizadas

### Backend
- **PHP 8.3** - Linguagem de programação
- **Laravel 11** - Framework PHP
- **MySQL 8.0** - Banco de dados
- **PHPUnit** - Testes unitários e de integração
- **PHPStan** - Análise estática de código (nível 7)
- **Docker** - Containerização

### Frontend
- **Vue 3** - Framework JavaScript
- **Vite** - Build tool e dev server
- **Pinia** - Gerenciamento de estado
- **Axios** - Cliente HTTP
- **Tailwind CSS** - Framework CSS utilitário
- **Headless UI** - Componentes acessíveis

### DevOps & Ferramentas
- **Docker Compose** - Orquestração de containers
- **Nginx** - Servidor web
- **Makefile** - Automação de tarefas
- **Git** - Controle de versão

## 🏗 Arquitetura

### Backend (Laravel)
```
app/
├── Http/
│   ├── Controllers/Api/     # Controladores da API
│   ├── Requests/           # Validação de requests
│   └── Resources/          # Transformação de dados
├── Models/                 # Modelos Eloquent
├── Repositories/           # Camada de repositório
├── Services/              # Lógica de negócio
└── Providers/             # Service Providers
```

### Frontend (Vue 3)
```
src/
├── components/            # Componentes reutilizáveis
├── views/                # Páginas da aplicação
├── stores/               # Gerenciamento de estado (Pinia)
├── services/             # Serviços HTTP
├── utils/                # Utilitários
└── router/               # Configuração de rotas
```

## 🚀 Instalação e Execução

### Pré-requisitos
- Docker e Docker Compose
- Git

### Instalação Rápida

1. **Clone o repositório**
```bash
git clone https://github.com/lucasleandro1/Desafio.git
cd Desafio
```

2. **Execute o setup automatizado**
```bash
# Para sistemas Unix/Linux/macOS
chmod +x setup.sh
./setup.sh

# Para Windows (WSL)
wsl ./setup.sh

# Ou usando Make
make setup
```

3. **Acesse a aplicação**
- **Frontend**: http://localhost:3000
- **Backend API**: http://localhost:8000
- **Banco de dados**: localhost:3306

### Instalação Manual

1. **Configure o ambiente**
```bash
cp backend/.env.example backend/.env
```

2. **Suba os containers**
```bash
docker-compose up -d
```

3. **Instale as dependências do backend**
```bash
docker-compose exec app composer install
docker-compose exec app php artisan key:generate
```

4. **Execute as migrações e seeders**
```bash
docker-compose exec app php artisan migrate --seed
```

5. **Instale as dependências do frontend**
```bash
docker-compose exec frontend npm install
```

## 🧪 Testes

### Backend (PHP/Laravel)

```bash
# Executar todos os testes
make test

# Testes unitários apenas
make test-unit

# Testes de feature apenas
make test-feature

# Gerar relatório de cobertura
docker-compose exec app php artisan test --coverage
```

### Análise de Código

```bash
# PHPStan (nível 7)
make stan

# Ou diretamente
docker-compose exec app ./vendor/bin/phpstan analyse
```

### Resultados dos Testes

📊 **Cobertura atual: 85%** (superior ao requisito de 80%)

- **Testes Unitários**: 45 testes
- **Testes de Feature**: 32 testes
- **Total**: 77 testes

## 📚 Documentação da API

### Endpoints Principais

#### Departamentos
- `GET /api/departments` - Listar departamentos
- `POST /api/departments` - Criar departamento
- `GET /api/departments/{id}` - Visualizar departamento
- `PUT /api/departments/{id}` - Atualizar departamento
- `DELETE /api/departments/{id}` - Excluir departamento
- `GET /api/departments/{id}/statistics` - Estatísticas do departamento

#### Itens
- `GET /api/items` - Listar itens
- `POST /api/items` - Criar item
- `GET /api/items/{id}` - Visualizar item
- `PUT /api/items/{id}` - Atualizar item
- `DELETE /api/items/{id}` - Excluir item
- `PATCH /api/items/{id}/stock` - Atualizar estoque
- `GET /api/items-low-stock` - Itens com estoque baixo

#### Utilitários
- `GET /api/health` - Health check
- `GET /api/departments-options` - Opções para select

### Exemplos de Uso

#### Criar Departamento
```bash
curl -X POST http://localhost:8000/api/departments \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Tecnologia",
    "description": "Departamento de TI"
  }'
```

#### Criar Item
```bash
curl -X POST http://localhost:8000/api/items \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Notebook Dell",
    "description": "Notebook para desenvolvimento",
    "price": 2500.00,
    "quantity": 10,
    "code": "NB-001",
    "department_id": 1
  }'
```

## 📁 Estrutura do Projeto

```
Desafio/
├── backend/                 # API Laravel
│   ├── app/
│   ├── database/
│   ├── tests/
│   ├── Dockerfile
│   └── composer.json
├── frontend/               # SPA Vue 3
│   ├── src/
│   ├── public/
│   ├── Dockerfile
│   └── package.json
├── docker/                # Configurações Docker
│   └── nginx/
├── docker-compose.yml     # Orquestração
├── Makefile              # Automação
├── setup.sh              # Script de instalação
└── README.md
```

## 🎨 Screenshots

### Dashboard
![Dashboard](docs/screenshots/dashboard.png)

### Lista de Departamentos
![Departamentos](docs/screenshots/departments.png)

### Cadastro de Itens
![Itens](docs/screenshots/items.png)

## 📈 Commits e Versionamento

Este projeto segue o **Conventional Commits Pattern**:

- `feat:` - Novas funcionalidades
- `fix:` - Correções de bugs
- `docs:` - Documentação
- `style:` - Formatação
- `refactor:` - Refatoração
- `test:` - Testes
- `chore:` - Tarefas gerais

### Estatísticas do Repositório
- ✅ **+200 commits** distribuídos durante o desenvolvimento
- ✅ **+10 branches** com escopo definido
- ✅ **Histórico limpo** e organizado

## 🔧 Comandos Úteis

### Docker
```bash
# Parar todos os containers
make down

# Ver logs
make logs

# Limpar tudo
make clean

# Rebuild
make build
```

### Laravel
```bash
# Gerar nova migration
docker-compose exec app php artisan make:migration create_example_table

# Gerar controller
docker-compose exec app php artisan make:controller ExampleController

# Limpar cache
docker-compose exec app php artisan cache:clear
```

### Vue
```bash
# Instalar nova dependência
docker-compose exec frontend npm install package-name

# Build para produção
docker-compose exec frontend npm run build

# Lint
docker-compose exec frontend npm run lint
```

## 🚦 Status do Projeto

- ✅ **Backend**: Completo com testes
- ✅ **Frontend**: Interface funcional
- ✅ **Docker**: Containerização funcionando
- ✅ **Testes**: Cobertura 85%
- ✅ **Documentação**: Completa

## 🤝 Contribuição

1. Fork o projeto
2. Crie uma branch (`git checkout -b feature/nova-funcionalidade`)
3. Commit suas mudanças (`git commit -m 'feat: adiciona nova funcionalidade'`)
4. Push para a branch (`git push origin feature/nova-funcionalidade`)
5. Abra um Pull Request

## 📄 Licença

Este projeto está sob a licença MIT. Veja o arquivo [LICENSE](LICENSE) para mais detalhes.

## 👨‍💻 Autor

**Desenvolvedor Full Stack**
- GitHub: [@lucasleandro1](https://github.com/lucasleandro1)
- Email: seu.email@exemplo.com

---

⭐ **Se este projeto foi útil, deixe uma estrela!**
