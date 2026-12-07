# Mercado Tawandi

Loja virtual de mercado, com catálogo de produtos, carrinho, cadastro, pedidos e área administrativa. O projeto registra os pedidos, mas não processa pagamentos.

O frontend usa React via CDN. A API foi feita em PHP, com sessões de login e banco MySQL.

## Preparação local

Use PHP 8 ou superior, PDO MySQL, mbstring e MySQL/MariaDB. Configure as variáveis `DB_*` do [.env.example](.env.example) no ambiente do PHP e crie um banco local novo.

Para preparar o esquema e criar a primeira conta administrativa, defina `SETUP_ADMIN_EMAIL` e `SETUP_ADMIN_PASSWORD` no ambiente. A senha deve ter pelo menos 12 caracteres.

```bash
php scripts/setup.php
php -S localhost:8000 -t fullstack_mercado_twandi/public
```

Abra `http://localhost:8000/`. O painel fica em `/admin.php`.

O setup só é executado pela linha de comando. Remova as variáveis `SETUP_ADMIN_*` após usá-lo. Ele não promove nem redefine contas existentes.

Veja [configuração e acesso](docs/SETUP.md) para os detalhes de instalação e [rotas da API](fullstack_mercado_twandi/README.md).
