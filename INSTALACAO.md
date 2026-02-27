# Guia de Instalação - Controle de Materiais

## 📦 Instalação do PostgreSQL no Windows

### Opção 1: Instalar PostgreSQL

1. **Baixar PostgreSQL**
   - Acesse: https://www.postgresql.org/download/windows/
   - Baixe a versão mais recente (recomendado 14 ou superior)

2. **Instalar PostgreSQL**
   - Execute o instalador
   - Durante a instalação:
     - Porta: 5432 (padrão)
     - Usuário superuser: `postgres`
     - Defina uma senha (ANOTE A SENHA!)
     - Localização: C:\Program Files\PostgreSQL\[versão]

3. **Verificar Instalação**
   - Abra o pgAdmin (vem junto com o PostgreSQL)
   - Teste a conexão com usuário `postgres` e sua senha

### Opção 2: Usar PostgreSQL com Docker

Se você tem Docker instalado:

```bash
docker run --name postgres-controle -e POSTGRES_PASSWORD=postgres -e POSTGRES_DB=controle_materiais -p 5432:5432 -d postgres:14
```

Depois, configure no `conexao.php`:
```php
$password = "postgres";  // Senha do Docker
```

## 🔧 Configuração do Sistema

### Passo 1: Configurar Banco de Dados

1. **Edite o arquivo `conexao.php`**
   - Abra com um editor de texto
   - Altere as credenciais:
   
```php
$host = "localhost";
$port = "5432";
$dbname = "controle_materiais";
$user = "postgres";           // Seu usuário
$password = "SUA_SENHA_AQUI"; // A senha que você definiu
```

### Passo 2: Criar o Banco de Dados

Abra o **pgAdmin** ou PowerShell e execute:

```bash
# Via pgAdmin: Servidores > PostgreSQL > Databases > Clicar direito > Create Database
# Nome: controle_materiais

# Via PowerShell/CMD:
psql -U postgres
CREATE DATABASE controle_materiais;
\q
```

### Passo 3: Importar Schema

**Método 1: Via pgAdmin**
1. Abra o pgAdmin
2. Conecte no banco `controle_materiais`
3. Vá em Tools > Query Tool
4. Abra o arquivo `schema.sql`
5. Execute (F5)

**Método 2: Via Linha de Comando**
```bash
psql -U postgres -d controle_materiais -f schema.sql
```

### Passo 4: Instalar Driver PDO PostgreSQL (se necessário)

**Verificar se já está instalado:**
Crie um arquivo `teste_pdo.php`:
```php
<?php
phpinfo();
// Procure por "PDO drivers" e veja se tem "pgsql"
?>
```

**Se não tiver, edite `php.ini`:**
1. Localize o `php.ini` no XAMPP (geralmente em `C:\xampp\php\php.ini`)
2. Procure por: `;extension=pdo_pgsql`
3. Remova o ponto e vírgula: `extension=pdo_pgsql`
4. Procure por: `;extension=pgsql`
5. Remova o ponto e vírgula: `extension=pgsql`
6. Reinicie o Apache no XAMPP

### Passo 5: Testar Sistema

1. **Inicie Apache no XAMPP**
2. **Acesse:** `http://localhost/controle_materiais`
3. **Teste as funcionalidades:**
   - Cadastre um item
   - Faça uma entrada
   - Consulte o histórico

## 🔍 Solução de Problemas

### Erro: "could not find driver"
- Instale a extensão PDO PostgreSQL no PHP
- Edite `php.ini` (veja Passo 4 acima)

### Erro: "connection refused"
- PostgreSQL não está rodando
- Inicie o serviço PostgreSQL:
  - Vá em: Painel de Controle > Serviços
  - Procure por "postgresql"
  - Clique em "Iniciar"

### Erro: "password authentication failed"
- Verifique a senha em `conexao.php`
- Teste conexão no pgAdmin

### Erro: "database does not exist"
- Execute o comando CREATE DATABASE (veja Passo 2)
- Verifique o nome do banco em `conexao.php`

## ✅ Checklist de Instalação

- [ ] PostgreSQL instalado
- [ ] pgAdmin funcionando
- [ ] Banco de dados `controle_materiais` criado
- [ ] Schema importado com sucesso
- [ ] Arquivo `conexao.php` configurado
- [ ] Extensão PDO PostgreSQL habilitada no PHP
- [ ] Apache/XAMPP rodando
- [ ] Acessa `http://localhost/controle_materiais` sem erros

## 📊 Teste Rápido

Após a instalação, teste com estes dados:

**1. Cadastre um item:**
- Código: TON-001
- Nome: Toner HP 1020
- Marca: HP
- Tipo: Toner

**2. Registre entrada:**
- Item: TON-001
- Quantidade: 5

**3. Consulte:**
- Selecione TON-001
- Veja o histórico

Se tudo funcionar, a instalação está completa! ✅


