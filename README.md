# 🚫 Don't Do It API

> API REST desenvolvida em Laravel 13 para registrar tudo o que você definitivamente não deveria fazer.

![Demo GIF](docs/demo.gif)

## 📋 Sobre o projeto

O **Don't Do It** é uma API de gerenciamento de tarefas com uma pegada diferente: em vez de listar o que você precisa fazer, ela lista o que você **não pode fazer de jeito nenhum**.

No fim do dia, você confere se falhou em alguma missão proibida. 😬

O projeto foi desenvolvido como portfólio para demonstrar conhecimentos em arquitetura de APIs REST, boas práticas de desenvolvimento back-end com Laravel e organização de código.

## ✨ Funcionalidades

| Ação | Descrição |
|---|---|
| **Criar tarefa** | Adiciona uma nova tarefa proibida à lista |
| **Listar tarefas** | Retorna todas as tarefas cadastradas |
| **Buscar tarefa** | Retorna uma tarefa específica pelo ID |
| **Editar tarefa** | Atualiza título e descrição de uma tarefa |
| **Marcar como falhada** | "Foi mal, falhei nessa" 😬 |
| **Apagar tarefa** | Remove uma tarefa da lista |

## 🛠️ Tecnologias utilizadas

- **PHP 8.5** + **Laravel 13**
- **MySQL** — banco de dados relacional
- **Eloquent ORM** — mapeamento objeto-relacional
- **Form Request** — validação de dados
- **Database Seeder** — dados iniciais engraçados pré-preenchidos
- **Blade** — interface simples para teste visual da API
- **Postman** — testes de endpoints durante desenvolvimento

## 🏗️ Arquitetura

```
app/
├── Http/
│   ├── Controllers/
│   │   └── TaskController.php       # Gerencia todas as ações de tarefas
│   └── Requests/
│       └── StoreTaskRequest.php     # Validação na criação de tarefas
└── Models/
    └── Task.php                     # Model com campos permitidos

database/
├── migrations/
│   └── create_tasks_table.php       # Estrutura da tabela
└── seeders/
    └── TaskSeeder.php               # Tarefas engraçadas pré-cadastradas
```

**Fluxo de uma requisição:**

```
Requisição → Validação (Form Request) → Controller → Eloquent → Banco → Resposta JSON
```

## 🧠 Decisões técnicas

### Por que separar a validação no Form Request?
O Controller não deve ser responsável por validar dados — ele só deve orquestrar o fluxo. O `StoreTaskRequest` concentra todas as regras de validação em um lugar só, deixando o Controller limpo e com uma única responsabilidade.

### Por que usar Route Model Binding?
Em vez de buscar manualmente `Task::find($id)` em cada método, o Laravel injeta automaticamente a tarefa certa pelo ID da URL. Se não existir, retorna 404 sozinho. Menos código, mais segurança.

### Por que usar Seeder?
O Seeder permite popular o banco com dados iniciais de forma reproduzível — qualquer pessoa que clonar o projeto pode rodar `php artisan db:seed --class=TaskSeeder` e já ter as tarefas engraçadas cadastradas, sem precisar inserir manualmente.

### Por que `failed` em vez de `completed`?
Porque o projeto tem personalidade própria. 😄 Uma tarefa não é "concluída" — ela é "falhada". O campo `failed` reflete exatamente a proposta do sistema.

## 🚀 Como rodar localmente

### Pré-requisitos

- PHP 8.2+
- Composer
- MySQL

### Instalação

```bash
# 1. Clone o repositório
git clone https://github.com/felipekauan1/dont-do-it-api.git
cd dont-do-it-api

# 2. Instale as dependências
composer install

# 3. Configure o ambiente
cp .env.example .env
php artisan key:generate

# 4. Configure o banco de dados no .env
DB_DATABASE=dont_do_it
DB_USERNAME=root
DB_PASSWORD=sua_senha

# 5. Crie o banco e rode as migrations
php artisan migrate

# 6. Popule o banco com as tarefas iniciais
php artisan db:seed --class=TaskSeeder
```

### Rodando o projeto

```bash
php artisan serve
```

Acesse `http://localhost:8000` no navegador.

## 📡 Endpoints da API

### Listar todas as tarefas
```
GET /api/tasks
```

**Resposta (200):**
```json
{
    "tasks": [
        {
            "id": 1,
            "title": "Não comer um alicate",
            "description": "A garantia não cobre danos internos.",
            "failed": 0,
            "created_at": "2026-05-17T...",
            "updated_at": "2026-05-17T..."
        }
    ]
}
```

### Buscar uma tarefa
```
GET /api/tasks/{id}
```

### Criar tarefa
```
POST /api/tasks
Content-Type: application/json

{
    "title": "Assaltar uma loja de armas",
    "description": "Tem armas lá"
}
```

**Resposta (201):**
```json
{
    "message": "Tarefa criada com sucesso!",
    "task": {
        "id": 2,
        "title": "Assaltar uma loja de armas",
        "description": "Tem armas lá",
        "failed": 0
    }
}
```

### Editar tarefa
```
PUT /api/tasks/{id}
Content-Type: application/json

{
    "title": "Novo título",
    "description": "Nova descrição"
}
```

### Marcar como falhada
```
PATCH /api/tasks/{id}/complete
```

**Resposta (200):**
```json
{
    "message": "Foi mal, falhei nessa"
}
```

### Apagar tarefa
```
DELETE /api/tasks/{id}
```

**Resposta (200):**
```json
{
    "message": "Tarefa deletada com sucesso!"
}
```

## 📸 Screenshots

![Demo GIF](docs/create-task.gif)

## 🌱 Tarefas pré-cadastradas pelo Seeder

O projeto já vem com algumas tarefas proibidas clássicas:

- 🚫 Atualizar produção na sexta às 17h
- 🚫 Apagar banco sem backup
- 🚫 Bater no padre com um ventilador
- 🚫 Ensinar matemática para um pombo
- 🚫 Discutir política com uma planta
- 🚫 Pedir silêncio para o liquidificador
- 🚫 Bater na mãe
- 🚫 Comer um alicate
- 🚫 Beijar o sapo
- 🚫 Bater no padre com um ventilador

## 📌 Possíveis melhorias futuras

- Data limite para cada tarefa proibida
- Estatísticas de falhas por dia

## 👨‍💻 Autor

Desenvolvido por **[@felipekauan1](https://github.com/felipekauan1)**

## 📄 Licença

Este projeto está sob a licença MIT.
