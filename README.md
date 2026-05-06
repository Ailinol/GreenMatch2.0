# 📱 GreenMatch - Documentação Completa do Projeto

## 📋 Índice
1. [Visão Geral](#visão-geral)
2. [Arquitetura do Projeto](#arquitetura-do-projeto)
3. [Estrutura de Pastas](#estrutura-de-pastas)
4. [Configuração](#configuração)
5. [Endpoints da API](#endpoints-da-api)
6. [Descrição dos Arquivos](#descrição-dos-arquivos)
7. [Como Usar no Postman](#como-usar-no-postman)
8. [Banco de Dados](#banco-de-dados)

---

## 🌱 Visão Geral

**GreenMatch** é uma plataforma web desenvolvida em PHP que conecta agricultores com potenciais compradores. O sistema permite que agricultores e clientes registem-se, criem perfis, e gerenciem seus produtos com informações detalhadas como categoria, preço, quantidade, e se são orgânicos.

### Funcionalidades Principais:
- ✅ Registro e autenticação de agricultores e clientes
- ✅ Gestão de produtos agrícolas
- ✅ Sistema de categorias de produtos
- ✅ Localização via GPS dos agricultores e clientes
- ✅ Filtros avançados de produtos (por nome, categoria, preço, localização)
- ✅ Listagem de produtos disponíveis
- ✅ API REST para integração
- ✅ Validação de dados e segurança com Bcrypt
- ✅ Transações de banco de dados

---

## 🏗️ Arquitetura do Projeto

O projeto segue o padrão **MVC (Model-View-Controller)**:

```
┌─────────────────────────────────────────────────┐
│           CLIENTE (Postman/Frontend)            │
└─────────────────────┬───────────────────────────┘
                      │ HTTP Request
                      ▼
┌─────────────────────────────────────────────────┐
│         index.php (Roteador Principal)          │
└────┬─────────────────────────────┬──────────────┘
     │                             │
  ┌──┴──┐ ┌────────┐ ┌──────────┐ │
  ▼     ▼ ▼        ▼ ▼          ▼ ▼
┌─────────────────────────────────────────┐
│          CONTROLADORES                  │
│  Farmer | Product | Client              │
└─────────┬───────┬──────┬────────────────┘
          │       │      │
┌─────────┴───────┴──┐  │
▼                   ▼  ▼
┌──────────────────────────────┐
│        MODELOS               │
│ Farmer | Product | Client    │
└──────────┬────────┬────────┬──┘
           │        │        │
           └────┬───┴────┬───┘
                ▼        ▼
    ┌──────────────────────────────┐
    │   Connection Class (PDO)     │
    └────────────┬─────────────────┘
                 ▼
        ┌─────────────────┐
        │  MySQL Database │
        │   (greenmatch)  │
        └─────────────────┘
```

---

## 📁 Estrutura de Pastas

```
semestral_pw/
│
├── index.php                          # Arquivo principal (router raiz)
│
├── configuration/
│   └── connect.php                    # Configuração BD e classe de conexão
│
├── controller/
│   ├── farmerController.php           # Controlador para gestão de agricultores
│   ├── productController.php          # Controlador para gestão de produtos
│   └── clientController.php           # Controlador para gestão de clientes
│
├── model/
│   ├── farmerModel.php                # Modelo de dados para agricultores
│   ├── productModel.php               # Modelo de dados para produtos
│   └── clientModel.php                # Modelo de dados para clientes
│
├── view/
│   ├── createFarmer.php               # Formulário de registro de agricultor
│   ├── CSS/
│   │   └── createFarmer.css           # Estilos do formulário
│   └── JS/
│       └── createFarmer.js            # Scripts do formulário
│
└── README.md                          # Este arquivo (Documentação)
```

---

## ⚙️ Configuração

### Pré-requisitos:
- PHP 7.4+
- MySQL/MariaDB
- Postman (para testar APIs)

### Passo 1: Configurar Banco de Dados
Edite `configuration/connect.php`:

```php
define('HOST', '127.0.0.1');        // Servidor MySQL
define('DATABASENAME', 'greenmatch'); // Nome da BD
define('USER', 'root');              // Utilizador MySQL
define('PASSWORD', '');               // Senha MySQL
```

### Passo 2: Iniciar Servidor PHP
```bash
cd /home/liliano/semestral_pw
php -S localhost:8000
```

O servidor estará disponível em: **http://localhost:8000**

---

## 🔌 Endpoints da API

### 📌 BASE URL
```
http://localhost:8000
```

---

### 🚜 ENDPOINTS DE AGRICULTORES

#### 1. Registar Agricultor (POST)
```
POST /farmerController.php?action=salvar
```

**Request Body (JSON):**
```json
{
  "nome": "João da Silva",
  "email": "joao@email.com",
  "senha": "senha123",
  "contacto": "+258 87 123 4567",
  "distrito_id": 1,
  "bairro_id": 1,
  "tipo_cultura_principal": "Milho",
  "bio": "Agricultor com 10 anos de experiência",
  "latitude": "-23.8815",
  "longitude": "35.4730"
}
```

**Resposta de Sucesso (201):**
```json
{
  "status": true,
  "mensagem": "Agricultor registado com sucesso!"
}
```

---

### 🥕 ENDPOINTS DE PRODUTOS

#### 1. Criar Produto (POST)
```
POST /productController.php?action=criar
```

**Request Body (JSON):**
```json
{
  "agricultor_id": 1,
  "categoria_id": 1,
  "nome": "Tomate Orgânico",
  "descricao": "Tomate fresco e saudável",
  "preco": 2.50,
  "quantidade_disponivel": 100,
  "unidade": "kg",
  "organico": 1,
  "imagem_url": "https://exemplo.com/tomate.jpg"
}
```

**Resposta de Sucesso (201):**
```json
{
  "sucesso": true,
  "produto_id": 1
}
```

**Campos Obrigatórios:**
- `agricultor_id` (inteiro)
- `categoria_id` (inteiro)
- `nome` (texto)
- `preco` (decimal, ≥ 0)
- `quantidade_disponivel` (decimal, ≥ 0)

**Campos Opcionais:**
- `descricao` (texto)
- `unidade` (padrão: "kg")
- `organico` (booleano, padrão: 0)
- `imagem_url` (URL da imagem)

---

#### 2. Listar Todos os Produtos (GET)
```
GET /productController.php?action=listar
```

**Resposta (200):**
```json
[
  {
    "id": 1,
    "agricultor_id": 1,
    "categoria_id": 1,
    "nome": "Tomate Orgânico",
    "descricao": "Tomate fresco e saudável",
    "preco": 2.50,
    "quantidade_disponivel": 100,
    "unidade": "kg",
    "organico": 1,
    "data_criacao": "2026-05-05 10:30:00"
  }
]
```

---

#### 3. Buscar Produto por ID (GET)
```
GET /productController.php?action=buscar&id=1
```

**Resposta (200):**
```json
{
  "id": 1,
  "agricultor_id": 1,
  "categoria_id": 1,
  "nome": "Tomate Orgânico",
  "descricao": "Tomate fresco e saudável",
  "preco": 2.50,
  "quantidade_disponivel": 100,
  "unidade": "kg",
  "organico": 1
}
```

**Erro (404):**
```json
{
  "sucesso": false,
  "mensagem": "Produto não encontrado."
}
```

---

#### 4. Filtrar Produtos por Nome (GET)
```
GET /productController.php?action=buscarPorNome&nome=Tomate
```

**Resposta (200):** Retorna array de produtos contendo o nome pesquisado

---

#### 5. Filtrar Produtos por Categoria (GET)
```
GET /productController.php?action=filtrarCategoria&categoria_id=1
```

**Resposta (200):** Retorna array de produtos da categoria especificada

---

#### 6. Filtrar Produtos por Faixa de Preço (GET)
```
GET /productController.php?action=filtrarPreco&min=1.00&max=5.00
```

**Resposta (200):** Retorna produtos com preço entre min e max

---

#### 7. Filtrar Produtos por Localização (GET)
```
GET /productController.php?action=filtrarLocalizacao&local=Gaza
```

**Resposta (200):** Retorna produtos de agricultores da localização especificada

---

#### 8. Listar Produtos Disponíveis (GET)
```
GET /productController.php?action=disponiveis
```

**Resposta (200):** Retorna apenas produtos com quantidade_disponível > 0

---

#### 9. Atualizar Produto (PUT)
```
PUT /productController.php?action=atualizar&id=1
```

**Request Body (JSON):**
```json
{
  "agricultor_id": 1,
  "categoria_id": 2,
  "nome": "Tomate Premium",
  "descricao": "Tomate de melhor qualidade",
  "preco": 3.50,
  "quantidade_disponivel": 150,
  "unidade": "kg",
  "organico": 1
}
```

**Resposta (200):**
```json
{
  "sucesso": true,
  "mensagem": "Produto atualizado com sucesso."
}
```

---

#### 10. Deletar Produto (DELETE)
```
DELETE /productController.php?action=deletar&id=1
```

**Resposta (200):**
```json
{
  "sucesso": true,
  "mensagem": "Produto deletado com sucesso."
}
```

**Erro (404):**
```json
{
  "sucesso": false,
  "mensagem": "Produto não encontrado."
}
```

---

## 📄 Descrição dos Arquivos

### 1️⃣ **index.php** (Router Principal)
- **Função:** Arquivo de entrada da aplicação
- **Responsabilidade:** Rotear as requisições para o controlador correto
- **Lógica:** Verifica o parâmetro GET `a` e instancia o controlador do agricultor

```php
require_once __DIR__ . '/controller/farmerController.php';
$controller = new farmerController();
$action = !empty($_GET['a']) ? $_GET['a'] : 'getAll';
$controller->{$action}();
```

---

### 2️⃣ **configuration/connect.php** (Conexão com BD)
- **Função:** Configurar conexão com MySQL
- **Classe:** `Connect` (classe base para todos os modelos)
- **Método:** `connectDataBase()` usa **PDO** para conexão segura

**Variáveis de Configuração:**
```php
HOST         = '127.0.0.1'
DATABASENAME = 'greenmatch'
USER         = 'root'
PASSWORD     = ''
```

**Características:**
- ✅ Usa PDO (mais seguro que mysqli)
- ✅ Suporta consultas preparadas (previne SQL Injection)
- ✅ Tratamento de exceções com try-catch

---

### 3️⃣ **controller/farmerController.php** (Controlador de Agricultores)
- **Função:** Manipular requisições relacionadas a agricultores
- **Métodos:** 
  - `salvar()` - Registar novo agricultor

**Fluxo:**
1. Recebe JSON do cliente
2. Valida dados
3. Passa para o Model
4. Retorna resposta JSON

---

### 4️⃣ **controller/productController.php** (Controlador de Produtos)
- **Função:** Manipular requisições relacionadas a produtos
- **Métodos:**
  - `criarProduto()` - Criar novo produto
  - `listar()` - Listar todos os produtos
  - `buscarPorId()` - Buscar produto específico
  - `atualizar()` - Atualizar um produto
  - `deletar()` - Deletar um produto
  - `responder()` - Enviar resposta JSON

**Validações Implementadas:**
- ✅ Método HTTP correto (POST, GET, PUT, DELETE)
- ✅ Campos obrigatórios
- ✅ Validação de tipos de dados
- ✅ Validação de valores negativos

**Códigos HTTP Usados:**
- `201` - Criado com sucesso
- `200` - OK
- `400` - Requisição inválida
- `404` - Não encontrado
- `405` - Método não permitido
- `422` - Entidade não processável (validação)
- `500` - Erro do servidor

---

### 5️⃣ **model/farmerModel.php** (Modelo de Agricultores)
- **Função:** Manipular dados de agricultores na BD
- **Classe:** `FarmerModel extends Connect`
- **Método Principal:** `registarAgricultor(array $dados)`

**Operações na BD:**
1. **Inserir em `utilizadores`** - Cria conta do utilizador
   - Nome, email, senha hashed, contacto, tipo_perfil
   - Senha é criptografada com **bcrypt**

2. **Inserir em `agricultores`** - Cria perfil de agricultor
   - Referência ao utilizador
   - Distrito, bairro, tipo de cultura, bio

3. **Inserir em `localizacoes`** - Armazena GPS (opcional)
   - Latitude e longitude da machamba

**Transações:** Usa `beginTransaction()` e `commit()` para garantir integridade dos dados

---

### 6️⃣ **model/productModel.php** (Modelo de Produtos)
- **Função:** Manipular dados de produtos na BD
- **Classe:** `ProductModel extends Connect`
- **Métodos Principais:**
  - `criarProduto(array $dados)` - Criar novo produto
  - `listarProdutos()` - Retornar todos os produtos
  - `listarPorId(int $id)` - Retornar um produto
  - `actualizarProduto(int $id, array $dados)` - Atualizar
  - `deletarProduto(int $id)` - Deletar

**Operações na BD:**
1. **Validação** - Verifica se agricultor existe e está ativo
2. **Inserção** - Cria registro em `produtos`
3. **Imagens** - Insere URL de imagem em `produto_imagens` (se fornecida)

**Segurança:**
- ✅ Consultas preparadas com placeholders (`:placeholder`)
- ✅ Validação de tipos de dados (int, float, string)
- ✅ Trim de strings (remove espaços)
- ✅ Transações em operações críticas

---

### 7️⃣ **view/createFarmer.php** (Formulário de Registro)
- **Função:** Página web para registro de agricultores
- **Tipo:** HTML + CSS + JavaScript

---

### 8️⃣ **view/CSS/createFarmer.css** (Estilos)
- **Função:** Estilos do formulário de registro

---

### 9️⃣ **view/JS/createFarmer.js** (Scripts)
- **Função:** Lógica JavaScript para o formulário
- **Responsabilidades:**
  - Validação de formulário no lado do cliente
  - Envio de dados via AJAX
  - Feedback visual ao utilizador

---

## 🧪 Como Usar no Postman

### Passo 1: Abrir o Postman
1. Baixe e instale o [Postman](https://www.postman.com/downloads/)
2. Abra a aplicação

### Passo 2: Criar uma Nova Request
1. Clique no botão **"New"** ou use `Ctrl+N`
2. Selecione **"HTTP"**

### Passo 3: Configurar a Request (Exemplo: Criar Produto)

**3.1 - Escolher Método HTTP**
- Clique no dropdown (atualmente "GET")
- Selecione **"POST"**

**3.2 - Insira a URL**
```
http://localhost:8000/productController.php?action=criar
```

**3.3 - Preparar o Body**
1. Clique em **"Body"**
2. Selecione **"raw"**
3. No dropdown à direita, escolha **"JSON"**
4. Cole o JSON:
```json
{
  "agricultor_id": 1,
  "categoria_id": 1,
  "nome": "Tomate Orgânico",
  "descricao": "Tomate fresco",
  "preco": 2.50,
  "quantidade_disponivel": 100,
  "unidade": "kg",
  "organico": 1,
  "imagem_url": "https://exemplo.com/tomate.jpg"
}
```

**3.4 - Enviar**
1. Clique no botão azul **"Send"**
2. Veja a resposta na seção "Response"

### Passo 4: Testar Outros Endpoints

**Listar Produtos (GET):**
```
GET http://localhost:8000/productController.php?action=listar
```
Clique em "Send" (sem body para GET)

**Buscar por ID (GET):**
```
GET http://localhost:8000/productController.php?action=buscar&id=1
```

**Atualizar Produto (PUT):**
```
PUT http://localhost:8000/productController.php?action=atualizar&id=1
```
Body (mesmo do criar, com dados atualizados)

**Deletar Produto (DELETE):**
```
DELETE http://localhost:8000/productController.php?action=deletar&id=1
```

---

## 🗄️ Banco de Dados (greenmatch)

### Tabelas Principais

#### 1. **utilizadores**
Armazena informações dos utilizadores do sistema (agricultores, compradores, etc.)

```sql
CREATE TABLE utilizadores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    contacto VARCHAR(20),
    tipo_perfil ENUM('agricultor', 'comprador', 'admin'),
    ativo TINYINT DEFAULT 1,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

---

#### 2. **agricultores**
Perfil específico de agricultores com informações agrícolas

```sql
CREATE TABLE agricultores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    utilizador_id INT UNIQUE NOT NULL,
    distrito_id INT,
    bairro_id INT,
    tipo_cultura_principal VARCHAR(100),
    bio TEXT,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id)
);
```

---

#### 3. **produtos**
Produtos agrícolas listados pelos agricultores

```sql
CREATE TABLE produtos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    agricultor_id INT NOT NULL,
    categoria_id INT NOT NULL,
    nome VARCHAR(150) NOT NULL,
    descricao TEXT,
    preco DECIMAL(10, 2) NOT NULL,
    quantidade_disponivel DECIMAL(10, 2),
    unidade VARCHAR(20) DEFAULT 'kg',
    organico TINYINT DEFAULT 0,
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (agricultor_id) REFERENCES agricultores(id),
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);
```

---

#### 4. **produto_imagens**
Imagens dos produtos

```sql
CREATE TABLE produto_imagens (
    id INT PRIMARY KEY AUTO_INCREMENT,
    produto_id INT NOT NULL,
    url VARCHAR(500) NOT NULL,
    principal TINYINT DEFAULT 0,
    FOREIGN KEY (produto_id) REFERENCES produtos(id)
);
```

---

#### 5. **localizacoes**
Localização GPS dos agricultores e outros utilizadores

```sql
CREATE TABLE localizacoes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    utilizador_id INT NOT NULL,
    label VARCHAR(100),
    latitude DECIMAL(10, 8),
    longitude DECIMAL(11, 8),
    principal TINYINT DEFAULT 0,
    fonte VARCHAR(50),
    data_criacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilizador_id) REFERENCES utilizadores(id)
);
```

---

#### 6. **categorias** (Assumida)
Categorias de produtos

```sql
CREATE TABLE categorias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    descricao TEXT
);
```

---

#### 7. **distritos e bairros** (Assumidas)
Divisões geográficas

```sql
CREATE TABLE distritos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL
);

CREATE TABLE bairros (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nome VARCHAR(100) NOT NULL,
    distrito_id INT NOT NULL,
    FOREIGN KEY (distrito_id) REFERENCES distritos(id)
);
```

---

## 🔐 Segurança

### ✅ Medidas Implementadas:

1. **Prevenção de SQL Injection**
   - Uso de consultas preparadas com placeholders
   - Exemplo: `:agricultor_id` em vez de concatenação

2. **Criptografia de Senhas**
   - Uso de `password_hash($dados['senha'], PASSWORD_BCRYPT)`
   - Nunca armazena senhas em texto plano

3. **Validação de Entrada**
   - Campos obrigatórios validados
   - Tipos de dados verificados
   - Valores negativos rejeitados

4. **Tratamento de Erros**
   - Exceções capturadas com try-catch
   - Rollback em caso de falha de transação

5. **Respostas JSON Seguras**
   - JSON_UNESCAPED_UNICODE para caracteres especiais
   - Headers apropriados (Content-Type)

---

## 🚀 Fluxo de Exemplo: Criar um Produto

```
1. Cliente envia POST request com JSON
   ↓
2. productController.php recebe a requisição
   ↓
3. Controlador valida os dados
   ├─ Verifica campos obrigatórios ✓
   ├─ Verifica tipos de dados ✓
   └─ Verifica valores válidos ✓
   ↓
4. Controlador chama model->criarProduto($dados)
   ↓
5. Model (productModel.php):
   ├─ Inicia transação
   ├─ Verifica se agricultor existe
   ├─ Insere em tabela produtos
   ├─ Insere imagem (se fornecida)
   ├─ Commit transação
   └─ Retorna resultado
   ↓
6. Controlador formata resposta JSON
   ↓
7. Cliente recebe:
   {
     "sucesso": true,
     "produto_id": 5
   }
```

---

## 📞 Suporte

Para dúvidas ou problemas:
1. Verifique se o servidor PHP está rodando: `php -S localhost:8000`
2. Verifique se MySQL está ativo
3. Confirme as credenciais em `configuration/connect.php`
4. Veja os logs de erro PHP ativados em todos os controllers

---

## 📝 Notas

- O projeto está em desenvolvimento
- Falta implementar autenticação com tokens JWT
- Sistema de permissões ainda não está completo
- Validação de localização GPS precisa ser refinada

---

**Última atualização:** 5 de maio de 2026
**Versão:** 1.0
**Desenvolvedor:** Equipa GreenMatch
