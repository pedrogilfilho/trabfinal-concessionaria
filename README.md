# Concessionária Gil - Sistema de Gerenciamento em Laravel

Um sistema web completo de gerenciamento de concessionária desenvolvido com **Laravel 11**, implementando todos os requisitos do Trabalho Final de Tópicos Especiais I.

## ✅ Requisitos Implementados

### CRUD Completo
O sistema permite criar, ler, atualizar e deletar registros de carros. Cada operação é validada e retorna mensagens de sucesso ou erro.

### Banco de Dados Relacional
Utiliza **MySQL** como banco de dados relacional com migrations e modelos Eloquent.

### Gerenciamento de Sessão
Implementa autenticação com **Laravel Auth**, permitindo login, registro e logout seguros.

### Upload de Arquivos
Funcionalidade de upload de imagens **PNG** ou **JPG** com validação de tipo e tamanho (máx 5MB).

### Uso de Cookies
Sistema de cookies para rastrear a **última marca de carro acessada** pelo usuário (duração: 30 dias).

### Boas Práticas
- Estrutura **MVC** clara com Controllers, Models e Views
- Validação de dados em formulários
- Mensagens de sucesso/erro intuitivas
- Código limpo e bem documentado
- Responsividade com Bootstrap 5

## 📁 Estrutura do Projeto

```
concessionaria_gil_laravel/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       └── CarroController.php      # Controller principal
│   └── Models/
│       └── Carro.php                    # Modelo de Carro
├── database/
│   └── migrations/
│       └── 2024_11_26_000001_create_carros_table.php
├── resources/
│   └── views/
│       ├── layout.blade.php             # Layout base
│       ├── welcome.blade.php            # Página inicial
│       ├── carros/
│       │   ├── index.blade.php          # Listar carros
│       │   ├── create.blade.php         # Criar carro
│       │   ├── edit.blade.php           # Editar carro
│       │   └── show.blade.php           # Detalhes do carro
│       └── auth/
│           ├── login.blade.php          # Login
│           └── register.blade.php       # Registro
├── routes/
│   └── web.php                          # Rotas da aplicação
├── public/
│   └── uploads/                         # Diretório de imagens
├── storage/
│   └── app/
│       └── public/                      # Storage público
├── .env.example                         # Variáveis de ambiente
├── composer.json                        # Dependências PHP
└── README.md                            # Este arquivo
```

## 🚀 Instalação e Configuração

### Pré-requisitos
- PHP 8.2 ou superior
- Composer
- MySQL 5.7 ou superior
- Node.js (opcional, para assets)

### Passos de Instalação

#### 1. Clonar o Repositório
```bash
git clone <seu-repositorio>
cd concessionaria_gil_laravel
```

#### 2. Instalar Dependências
```bash
composer install
```

#### 3. Configurar Variáveis de Ambiente
```bash
cp .env.example .env
php artisan key:generate
```

Edite o arquivo `.env` com suas configurações:
```env
APP_NAME="Concessionária Gil"
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=concessionaria_gil
DB_USERNAME=root
DB_PASSWORD=
```

#### 4. Criar Banco de Dados
```bash
mysql -u root -p
CREATE DATABASE concessionaria_gil;
EXIT;
```

#### 5. Executar Migrations
```bash
php artisan migrate
```

#### 6. Criar Link Simbólico para Storage
```bash
php artisan storage:link
```

#### 7. Iniciar o Servidor
```bash
php artisan serve
```

Acesse em `http://localhost:8000`

## 📋 Funcionalidades

### Página Inicial
- Apresentação do sistema
- Links para catálogo, login e registro
- Descrição das funcionalidades

### Autenticação
- **Login**: Acesso com email e senha
- **Registro**: Criação de nova conta
- **Logout**: Saída segura da aplicação
- **Sessão**: Gerenciamento automático de sessão

### Gerenciamento de Carros
- **Listar**: Visualizar todos os carros em grid responsivo
- **Criar**: Adicionar novo carro com imagem
- **Editar**: Atualizar informações e imagem
- **Deletar**: Remover carro com confirmação
- **Detalhes**: Visualizar informações completas

### Validações
- Campos obrigatórios: marca, modelo, ano, preço
- Tipos de arquivo: apenas PNG e JPG
- Tamanho máximo: 5MB
- Mensagens de erro claras

### Cookies
- Rastreamento de última marca acessada
- Duração: 30 dias
- Restauração automática

## 🛠️ Tecnologias Utilizadas

| Componente | Tecnologia |
|-----------|-----------|
| **Framework** | Laravel 11 |
| **Linguagem** | PHP 8.2+ |
| **Database** | MySQL 5.7+ |
| **Frontend** | Bootstrap 5 |
| **ORM** | Eloquent |
| **Autenticação** | Laravel Auth |
| **Storage** | Laravel Storage |

## 📝 Comandos Úteis

```bash
# Executar servidor
php artisan serve

# Executar migrations
php artisan migrate

# Reverter última migration
php artisan migrate:rollback

# Resetar banco de dados
php artisan migrate:fresh

# Criar modelo com migration
php artisan make:model Carro -m

# Criar controller
php artisan make:controller CarroController

# Listar rotas
php artisan route:list

# Limpar cache
php artisan cache:clear
php artisan config:clear
```

## 🔐 Segurança

- Proteção CSRF em todos os formulários
- Hash seguro de senhas com bcrypt
- Validação de entrada em servidor e cliente
- Proteção contra SQL injection via Eloquent
- Armazenamento seguro de imagens
- Autenticação via sessão HTTP-only

## 📱 Responsividade

A aplicação é totalmente responsiva e funciona em:
- Desktop (1920px+)
- Tablet (768px - 1024px)
- Mobile (320px - 767px)

## 🧪 Testes

Para executar testes (se implementados):
```bash
php artisan test
```

## 📊 Estrutura de Dados

### Tabela: carros
```sql
CREATE TABLE carros (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  marca VARCHAR(100) NOT NULL,
  modelo VARCHAR(100) NOT NULL,
  ano INT NOT NULL,
  preco INT NOT NULL,
  descricao TEXT,
  imagem_url VARCHAR(500),
  imagem_path VARCHAR(500),
  created_at TIMESTAMP,
  updated_at TIMESTAMP,
  INDEX(marca),
  INDEX(ano)
);
```

### Tabela: users
```sql
CREATE TABLE users (
  id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(255) NOT NULL,
  email VARCHAR(255) UNIQUE NOT NULL,
  email_verified_at TIMESTAMP,
  password VARCHAR(255) NOT NULL,
  remember_token VARCHAR(100),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```


## 📚 Documentação Útil

- [Laravel Documentation](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Laravel Authentication](https://laravel.com/docs/authentication)
- [Laravel Storage](https://laravel.com/docs/filesystem)
- [Bootstrap 5](https://getbootstrap.com/docs/5.0)

## 👤 Autor

Desenvolvido como Trabalho Final da disciplina de **Tópicos Especiais I**.


## ❓ Suporte

Se encontrar problemas:

1. Verifique se o PHP 8.2+ está instalado
2. Verifique se o MySQL está rodando
3. Verifique as variáveis de ambiente em `.env`
4. Execute `php artisan migrate:fresh` para resetar o banco
5. Limpe o cache com `php artisan cache:clear`

Para mais ajuda, consulte a documentação oficial do Laravel.
