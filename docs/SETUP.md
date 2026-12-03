# Configuração local

Requer PHP 8+, PDO MySQL/mbstring e MySQL/MariaDB. Use um banco local novo e isolado.

1. Configure `DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS` no processo PHP. Não há loader dotenv.
2. Crie o banco vazio e revise `fullstack_mercado_twandi/database/schema.sql`.
3. Defina `SETUP_ADMIN_EMAIL` e `SETUP_ADMIN_PASSWORD` no ambiente local; use uma senha exclusiva com pelo menos 12 caracteres.
4. Na raiz do repositório, execute `php scripts/setup.php`.
5. Remova as variáveis `SETUP_ADMIN_*` do ambiente após o comando.
6. Sirva somente `fullstack_mercado_twandi/public/`, mantendo o backend adjacente.

O setup CLI cria o esquema, garante a coluna administrativa e inclui produtos demonstrativos. Ele cria uma conta administrativa somente se o e-mail informado ainda não existir. Nunca promove, reseta ou modifica uma conta existente. Se o e-mail já pertencer a um usuário comum, escolha outro e-mail exclusivo para a conta administrativa.

A conexão usada pelo HTTP não executa esquema, seeds ou criação/promoção de contas. Bancos antigos devem ser revisados antes de executar o setup. Nenhum banco de produção foi alterado por esta correção.

## Autorização e contrato

A sessão identifica o usuário. `exigirLogin()` protege pedidos e `exigirAdmin()` protege produtos. O campo `eh_admin` controla o privilégio. Após configuração, a leitura do catálogo é `GET /fullstack_mercado_twandi/public/api/index.php?rota=produtos`.

O projeto registra pedidos sem processar pagamentos. Contas criadas em versões antigas devem ser avaliadas pelo responsável pelo ambiente: a mudança de código não remove nem revoga contas existentes. Históricos Git também podem conter valores antigos.
