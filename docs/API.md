# 📚 Documentação da API - Desafio

## Visão Geral

Esta API RESTful foi desenvolvida com Laravel 11 para gerenciar departamentos e itens de uma empresa. A API segue os padrões REST e utiliza JSON para comunicação.

**Base URL**: `http://localhost:8000/api`

## Autenticação

Atualmente a API não implementa autenticação, mas está preparada para receber tokens Bearer no header:

```http
Authorization: Bearer {token}
```

## Headers Padrão

```http
Content-Type: application/json
Accept: application/json
```

## Códigos de Status HTTP

- `200` - OK (sucesso)
- `201` - Created (recurso criado)
- `204` - No Content (deletado com sucesso)
- `400` - Bad Request (dados inválidos)
- `404` - Not Found (recurso não encontrado)
- `422` - Unprocessable Entity (erro de validação)
- `500` - Internal Server Error (erro interno)

---

## 🏢 Departamentos

### Listar Departamentos

```http
GET /api/departments
```

**Parâmetros de Query:**
- `search` (string, opcional) - Busca por nome ou descrição
- `per_page` (int, opcional, default: 15) - Itens por página
- `page` (int, opcional, default: 1) - Página atual

**Exemplo de Resposta:**
```json
{
    "data": [
        {
            "id": 1,
            "name": "Tecnologia",
            "description": "Departamento de TI",
            "created_at": "2024-01-15T10:30:00.000000Z",
            "updated_at": "2024-01-15T10:30:00.000000Z",
            "items_count": 5
        }
    ],
    "links": {
        "first": "http://localhost:8000/api/departments?page=1",
        "last": "http://localhost:8000/api/departments?page=1",
        "prev": null,
        "next": null
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "per_page": 15,
        "to": 1,
        "total": 1
    }
}
```

### Criar Departamento

```http
POST /api/departments
```

**Corpo da Requisição:**
```json
{
    "name": "Tecnologia",
    "description": "Departamento de TI"
}
```

**Validações:**
- `name`: obrigatório, string, máximo 255 caracteres, único
- `description`: opcional, string, máximo 1000 caracteres

### Visualizar Departamento

```http
GET /api/departments/{id}
```

**Exemplo de Resposta:**
```json
{
    "data": {
        "id": 1,
        "name": "Tecnologia",
        "description": "Departamento de TI",
        "created_at": "2024-01-15T10:30:00.000000Z",
        "updated_at": "2024-01-15T10:30:00.000000Z",
        "items_count": 5
    }
}
```

### Atualizar Departamento

```http
PUT /api/departments/{id}
```

**Corpo da Requisição:**
```json
{
    "name": "Tecnologia Atualizado",
    "description": "Descrição atualizada"
}
```

### Excluir Departamento

```http
DELETE /api/departments/{id}
```

**Nota:** Não é possível excluir departamentos que possuem itens associados.

### Estatísticas do Departamento

```http
GET /api/departments/{id}/statistics
```

**Exemplo de Resposta:**
```json
{
    "data": {
        "department_id": 1,
        "total_items": 10,
        "total_value": 25000.50,
        "low_stock_items": 2,
        "out_of_stock_items": 0,
        "average_price": 2500.05
    }
}
```

---

## 📦 Itens

### Listar Itens

```http
GET /api/items
```

**Parâmetros de Query:**
- `search` (string, opcional) - Busca por nome, descrição ou código
- `department_id` (int, opcional) - Filtrar por departamento
- `low_stock` (boolean, opcional) - Apenas itens com estoque baixo
- `per_page` (int, opcional, default: 15) - Itens por página
- `page` (int, opcional, default: 1) - Página atual

**Exemplo de Resposta:**
```json
{
    "data": [
        {
            "id": 1,
            "name": "Notebook Dell",
            "description": "Notebook para desenvolvimento",
            "code": "NB-001",
            "price": 2500.00,
            "quantity": 10,
            "department_id": 1,
            "created_at": "2024-01-15T10:30:00.000000Z",
            "updated_at": "2024-01-15T10:30:00.000000Z",
            "stock_status": "normal",
            "department": {
                "id": 1,
                "name": "Tecnologia"
            }
        }
    ],
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 1,
        "per_page": 15,
        "to": 1,
        "total": 1
    }
}
```

### Criar Item

```http
POST /api/items
```

**Corpo da Requisição:**
```json
{
    "name": "Notebook Dell",
    "description": "Notebook para desenvolvimento",
    "code": "NB-001",
    "price": 2500.00,
    "quantity": 10,
    "department_id": 1
}
```

**Validações:**
- `name`: obrigatório, string, máximo 255 caracteres
- `description`: opcional, string, máximo 1000 caracteres
- `code`: obrigatório, string, máximo 50 caracteres, único
- `price`: obrigatório, numeric, mínimo 0.01
- `quantity`: obrigatório, integer, mínimo 0
- `department_id`: obrigatório, integer, deve existir na tabela departments

### Visualizar Item

```http
GET /api/items/{id}
```

### Atualizar Item

```http
PUT /api/items/{id}
```

### Excluir Item

```http
DELETE /api/items/{id}
```

### Atualizar Estoque

```http
PATCH /api/items/{id}/stock
```

**Corpo da Requisição:**
```json
{
    "quantity": 15
}
```

### Itens com Estoque Baixo

```http
GET /api/items-low-stock
```

Retorna itens com quantidade menor ou igual a 5 unidades.

---

## 🔧 Utilitários

### Health Check

```http
GET /api/health
```

**Exemplo de Resposta:**
```json
{
    "status": "ok",
    "timestamp": "2024-01-15T10:30:00.000000Z",
    "version": "1.0.0",
    "database": "connected",
    "environment": "local"
}
```

### Opções de Departamentos

```http
GET /api/departments-options
```

Retorna lista simplificada para uso em selects.

**Exemplo de Resposta:**
```json
{
    "data": [
        {
            "id": 1,
            "name": "Tecnologia"
        },
        {
            "id": 2,
            "name": "Recursos Humanos"
        }
    ]
}
```

---

## 📊 Estrutura de Resposta Padrão

### Sucesso com Dados

```json
{
    "data": {
        // dados do recurso
    }
}
```

### Sucesso com Lista

```json
{
    "data": [
        // array de recursos
    ],
    "links": {
        "first": "url_primeira_pagina",
        "last": "url_ultima_pagina",
        "prev": "url_pagina_anterior",
        "next": "url_proxima_pagina"
    },
    "meta": {
        "current_page": 1,
        "from": 1,
        "last_page": 10,
        "per_page": 15,
        "to": 15,
        "total": 150
    }
}
```

### Erro de Validação (422)

```json
{
    "message": "The given data was invalid.",
    "errors": {
        "name": [
            "O campo nome é obrigatório."
        ],
        "email": [
            "O campo email deve ser um endereço válido."
        ]
    }
}
```

### Erro 404

```json
{
    "message": "Departamento não encontrado."
}
```

### Erro 500

```json
{
    "message": "Erro interno do servidor."
}
```

---

## 🧪 Exemplos de Uso com cURL

### Criar Departamento

```bash
curl -X POST http://localhost:8000/api/departments \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Tecnologia",
    "description": "Departamento de TI"
  }'
```

### Listar Departamentos com Busca

```bash
curl -X GET "http://localhost:8000/api/departments?search=tecnologia&per_page=10" \
  -H "Accept: application/json"
```

### Criar Item

```bash
curl -X POST http://localhost:8000/api/items \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "name": "Notebook Dell",
    "description": "Notebook para desenvolvimento",
    "code": "NB-001",
    "price": 2500.00,
    "quantity": 10,
    "department_id": 1
  }'
```

### Atualizar Estoque

```bash
curl -X PATCH http://localhost:8000/api/items/1/stock \
  -H "Content-Type: application/json" \
  -H "Accept: application/json" \
  -d '{
    "quantity": 15
  }'
```

---

## 🎯 Status de Estoque

Os itens possuem um campo calculado `stock_status` baseado na quantidade:

- `out_of_stock` - Quantidade = 0
- `low_stock` - Quantidade ≤ 5
- `normal` - Quantidade > 5

---

## 📝 Notas Importantes

1. **Paginação**: Todas as listagens são paginadas por padrão (15 itens por página)
2. **Busca**: Suporta busca case-insensitive nos campos principais
3. **Relacionamentos**: Departamentos não podem ser excluídos se possuem itens
4. **Validação**: Todos os campos são validados no backend
5. **Timestamps**: Todos os recursos possuem `created_at` e `updated_at`
6. **Códigos únicos**: Códigos de itens devem ser únicos no sistema
7. **Preços**: Valores monetários são armazenados como decimal(10,2)

---

## 🚀 Testando a API

Para testar a API, você pode usar:

1. **Postman**: Importe as rotas usando a collection que pode ser gerada
2. **Thunder Client**: Extensão do VS Code para testes de API
3. **Insomnia**: Cliente REST alternativo
4. **cURL**: Comandos de linha de comando (exemplos acima)

A API está configurada para CORS, permitindo requisições do frontend em `http://localhost:3000`.
