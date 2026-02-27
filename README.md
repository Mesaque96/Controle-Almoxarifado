# Sistema de Controle de Materiais

Sistema completo para controle de materiais de uso e consumo desenvolvido em PHP, JavaScript e PostgreSQL.

## 📋 Funcionalidades

### ✅ Cadastro de Item
- Cadastro de materiais com marca, código interno e tipo
- Tipos predefinidos: Toner, Tinta, Papel, Teclado, Mouse, etc.
- Suporte a diferentes unidades de medida (unidade, caixa, pacote, etc.)
- Campo de observações para informações adicionais

### ➕ Entrada de Material
- Registro de entrada de materiais no estoque
- Identificação por item cadastrado
- Campo para responsável pela entrada
- Observações sobre a entrada

### ➖ Saída de Material
- Registro de saída/consumo de materiais
- Validação de estoque suficiente
- Prevenção de saídas com estoque negativo
- Campo para responsável e finalidade

### 🔍 Consulta com Histórico
- Consulta completa de qualquer item cadastrado
- Informações do item: código, nome, marca, tipo, unidade
- **Histórico completo** de todas as movimentações (entradas e saídas)
- Estoque atual em tempo real
- Data e hora de cada movimentação
- Identificação de responsável por cada movimentação

### 📊 Visualização de Estoque
- Listagem de todos os itens cadastrados
- Estoque atual de cada item
- Destaque visual para itens sem estoque
- Acesso rápido ao histórico de cada item

## 🛠️ Tecnologias Utilizadas

- **PHP** - Backend e lógica de negócio
- **PostgreSQL** - Banco de dados relacional
- **JavaScript** - Interatividade (implícito via formulários)
- **HTML/CSS** - Interface moderna e responsiva

## 📦 Instalação

### Pré-requisitos
- PHP 7.4 ou superior
- PostgreSQL 12 ou superior
- Web Server (Apache/Nginx) ou XAMPP

### Passo 1: Configurar PostgreSQL

1. Instale o PostgreSQL se ainda não tiver
2. Crie o banco de dados:
```bash
createdb controle_materiais
```

3. Configure as credenciais no arquivo `conexao.php`:
```php
$host = "localhost";
$port = "5432";
$dbname = "controle_materiais";
$user = "postgres";  // Seu usuário PostgreSQL
$password = "sua_senha";  // Sua senha PostgreSQL
```

### Passo 2: Criar Tabelas

Execute o script SQL fornecido:
```bash
psql -U postgres -d controle_materiais -f schema.sql
```

Ou via interface gráfica do pgAdmin:
- Conecte ao banco `controle_materiais`
- Abra o arquivo `schema.sql` e execute o script

### Passo 3: Copiar Arquivos

Copie todos os arquivos para a pasta do seu servidor web:
- XAMPP: `C:\xampp\htdocs\controle_materiais\`
- Apache: `/var/www/html/controle_materiais/`
- Ou a pasta configurada no seu servidor

### Passo 4: Configurar Servidor

Se usar XAMPP:
1. Inicie o Apache no painel de controle do XAMPP
2. Acesse: `http://localhost/controle_materiais`

Se usar Apache/Nginx manualmente:
- Certifique-se de que mod_rewrite está habilitado (Apache)
- Ajuste permissões se necessário

## 🗄️ Estrutura do Banco de Dados

### Tabelas

**itens**: Armazena informações dos materiais cadastrados
- id (Serial, PK)
- codigo_interno (VARCHAR, único)
- nome (VARCHAR)
- marca (VARCHAR)
- tipo (VARCHAR)
- unidade (VARCHAR)
- observacoes (TEXT)
- data_cadastro (TIMESTAMP)

**movimentacoes**: Registra todas as entradas e saídas
- id (Serial, PK)
- item_id (INTEGER, FK)
- tipo_movimentacao (VARCHAR: 'entrada' ou 'saida')
- quantidade (INTEGER)
- data_movimentacao (TIMESTAMP)
- observacoes (TEXT)
- usuario (VARCHAR)

### Views

**estoque_atual**: View que calcula o estoque atual de cada item
- Soma todas as entradas
- Subtrai todas as saídas
- Resultado em tempo real

### Funções

**registrar_entrada()**: Função para registrar entrada de materiais  
**registrar_saida()**: Função para registrar saída com validação de estoque

## 📁 Estrutura de Arquivos

```
controle_materiais/
├── index.php              # Menu principal
├── conexao.php            # Configuração do banco
├── cadastrar_item.php     # Interface de cadastro
├── salvar_cadastro.php    # Processa cadastro
├── entrada_material.php   # Interface de entrada
├── salvar_entrada.php     # Processa entrada
├── saida_material.php     # Interface de saída
├── salvar_saida.php       # Processa saída
├── consultar.php          # Consulta com histórico
├── listar_estoque.php     # Visualização de estoque
├── schema.sql             # Script de criação do banco
├── README.md              # Este arquivo
└── css/
    └── styles.css         # Estilos da interface
```

## 🎨 Interface

A interface foi desenvolvida com:
- Design moderno e profissional
- Layout responsivo (funciona em desktop, tablet e mobile)
- Cores em gradiente (roxo/azul)
- Feedback visual para ações
- Mensagens de sucesso/erro
- Tabelas organizadas e fáceis de ler

## 📝 Fluxo de Uso

1. **Cadastro**: Primeiro cadastre os materiais com código, nome, marca e tipo
2. **Entrada**: Quando novos materiais chegam, registre a entrada
3. **Saída**: Quando houver consumo, registre a saída
4. **Consulta**: Visualize o histórico completo de qualquer item
5. **Estoque**: Acompanhe o estoque atual de todos os materiais

## 🔒 Segurança

O código implementa:
- Prepared Statements (PDO) para prevenir SQL Injection
- Validação de dados de entrada
- Validação de estoque antes de saídas
- Escape de dados de saída (htmlspecialchars)

## 🚀 Melhorias Futuras

Possíveis expansões:
- Autenticação de usuários
- Relatórios em PDF
- Gráficos de consumo
- Notificações de estoque baixo
- Exportação para Excel
- Código de barras

## 📞 Suporte

Para dúvidas ou problemas:
1. Verifique se o PostgreSQL está rodando
2. Confirme as credenciais em `conexao.php`
3. Verifique se o schema foi aplicado corretamente
4. Veja os logs de erro do servidor web

## 📄 Licença

Este sistema foi desenvolvido para uso interno em empresas.


