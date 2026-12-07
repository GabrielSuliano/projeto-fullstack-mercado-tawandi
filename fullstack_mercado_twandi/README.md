# API do Mercado Tawandi

A instalação está no [README principal](../README.md) e em [configuração local](../docs/SETUP.md). O servidor deve ter `public/` como pasta pública, mantendo o backend adjacente.

As rotas usam o parâmetro `rota` em `api/index.php`:

| Método | Rota | Uso |
| --- | --- | --- |
| GET | `produtos` | Consultar catálogo |
| POST | `auth.login` | Entrar |
| POST | `auth.registrar` | Cadastrar usuário |
| POST | `auth.logout` | Sair |
| POST | `pedidos.criar` | Registrar pedido |
| GET | `admin.produtos.listar` | Consultar produtos no painel |
| POST | `admin.produtos.criar` | Criar produto |
| POST | `admin.produtos.atualizar` | Atualizar produto |
| POST | `admin.produtos.excluir` | Excluir produto |

POSTs recebem JSON. Pedidos exigem sessão de usuário; as rotas de produtos do painel exigem administrador.
