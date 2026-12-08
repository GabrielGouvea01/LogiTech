# LogiTech - Sistema de Chamados

## Explicação do projeto

O LogiTech é uma aplicação web desenvolvida em PHP para cadastrar, consultar, atualizar, filtrar e excluir chamados técnicos. Cada chamado possui título, descrição, prioridade e status. O sistema também relaciona chamados com técnicos registrados no banco de dados.

O projeto foi organizado com separação de responsabilidades e serve como exemplo prático dos conceitos estudados em MVC, acesso a dados, segurança web e desenvolvimento de APIs em PHP.

## Estrutura MVC

### Model

Os models representam os dados e a comunicação com o banco PostgreSQL:

- `app/Models/BaseModel.php` centraliza a conexão PDO, a busca por ID e a exclusão.
- `app/Models/Chamado.php` contém as operações de listagem, criação, atualização e filtragem de chamados.
- `app/Models/Tecnico.php` representa os técnicos cadastrados.

O PDO prepara os comandos SQL e utiliza parâmetros vinculados para evitar a interpolação direta dos dados enviados pelo usuário.

### View

As views apresentam os dados ao usuário em HTML:

- `app/Views/chamados/criar.php`
- `app/Views/chamados/editar.php`
- `app/Views/chamados/listar.php`
- `app/Views/layouts/base.php`

A classe `App\core\View` realiza a renderização das páginas, escapa valores exibidos em HTML e gera o campo CSRF dos formulários.

### Controller

Os controllers recebem as ações das rotas, executam validações e coordenam models e views:

- `ChamadoController` controla abertura, listagem, edição, atualização e exclusão.
- `TecnicoController` fornece a listagem e consulta de técnicos.
- `BaseController` oferece recursos compartilhados como redirecionamento e respostas JSON.

## Conceitos utilizados

### MVC

MVC é o padrão que separa a aplicação em Model, View e Controller. Essa divisão facilita manutenção, testes e reutilização do código.

### Roteamento

O arquivo `public/index.php` atua como front controller e interpreta o parâmetro `url`. Por exemplo, `?url=chamado/editar/5` identifica o controller `ChamadoController`, o método `editar` e o parâmetro `5`.

O servidor embutido do PHP utiliza `public/router.php` para encaminhar todas as rotas do sistema ao front controller.

### Composer e autoload

O Composer gera o autoload conforme as configurações PSR-4 do `composer.json`. Os namespaces `App` e `Config` correspondem às pastas `app` e `config`. Assim, as classes podem ser carregadas automaticamente sem o uso manual de `require` em cada arquivo.

### PDO e PostgreSQL

PDO é utilizado para acessar o PostgreSQL de forma preparada e segura. A conexão é centralizada na classe `Config\Database` e usa `pdo_pgsql`.

Consultas preparadas são usadas para evitar SQL Injection. Também são utilizados:

- `LEFT JOIN` para relacionar chamados e seus técnicos;
- parâmetros associados com `PDO::PARAM_INT` e `PDO::PARAM_STR`;
- campos com restrições de prioridade e status;
- chave estrangeira entre `chamados.tecnico_id` e `tecnicos.id`.

### Segurança com CSRF

Os formulários recebem um token gerado pela sessão. Antes de salvar, atualizar ou excluir, o controller compara o token enviado com o token armazenado na sessão usando `hash_equals`.

### Validação de dados

Os dados recebidos por `$_POST` são convertidos e validados no controller. Títulos e descrições não podem estar vazios; prioridade e status precisam pertencer aos valores permitidos pelo sistema.

### Sessões e mensagens temporárias

Variáveis de sessão armazenam mensagens de sucesso, erros de validação e valores antigos dos formulários. Esses dados são conhecidos como mensagens flash e são removidos após serem utilizados.

### Respostas JSON

As ações de listagem podem devolver dados em JSON. A API `apiListar` utiliza `BaseController::jsonResponse()` para definir o código HTTP e o cabeçalho `application/json`.

### CRUD

O sistema implementa as operações básicas de CRUD:

- Create: cadastrar chamado;
- Read: listar e consultar chamados;
- Update: alterar chamado;
- Delete: remover chamado.

## Requisitos

- PHP 8.4 ou superior
- Composer
- PostgreSQL
- Extensões PHP `pdo_pgsql` e `pgsql`

No Windows, confirme que as extensões estão habilitadas no `php.ini`:

```ini
extension=pdo_pgsql
extension=pgsql
```

## Instalação

1. Acesse a pasta do projeto:

```powershell
cd C:\Users\I1D35\Documents\I1D35\MVC\LogiTech
```

2. Instale o Composer, caso ainda não esteja instalado.

3. Gere o autoload das classes:

```powershell
composer dump-autoload
```

4. No PostgreSQL, crie o usuário e o banco caso ainda não existam:

```powershell
psql -U postgres -c "CREATE ROLE logitech WITH LOGIN PASSWORD 'logitech';"
psql -U postgres -c "CREATE DATABASE logitech_db OWNER logitech;"
```

5. Configure o banco PostgreSQL com o script [database.sql](database.sql):

```powershell
psql -U postgres -d logitech_db -f database.sql
```

As configurações padrão estão em [config/Database.php](config/Database.php):

```text
Host: 192.168.10.21
Banco: logitech_db
Usuário: logitech
Senha: logitech
```

Altere essas constantes caso o ambiente PostgreSQL use outros dados.

## Executando

Execute o servidor embutido do PHP a partir da pasta do projeto:

```powershell
php -S localhost:8000 -t public public/router.php
```

A aplicação estará disponível em:

```text
http://localhost:8000
```

## Rotas principais

- `?url=chamado/index` - Lista os chamados
- `?url=chamado/criar` - Formulário de novo chamado
- `?url=chamado/salvar` - Salva um chamado via POST
- `?url=chamado/editar/{id}` - Edita um chamado
- `?url=chamado/atualizar` - Atualiza um chamado via POST
- `?url=chamado/excluir` - Exclui um chamado via POST
- `?url=tecnico/index` - Lista os técnicos

## Banco de dados

O script [database.sql](database.sql) cria as tabelas `tecnicos` e `chamados`, incluindo:

- IDs gerados automaticamente
- Relacionamento entre chamado e técnico
- Valores padrão para prioridade e status
- Dados iniciais de exemplo

