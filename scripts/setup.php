<?php
declare(strict_types=1);

// Executar apenas como comando explícito, nunca por HTTP.
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if (!filter_var(getenv('SETUP_ADMIN_EMAIL') ?: '', FILTER_VALIDATE_EMAIL)
    || strlen(getenv('SETUP_ADMIN_PASSWORD') ?: '') < 12) {
    fwrite(STDERR, "Defina SETUP_ADMIN_EMAIL e SETUP_ADMIN_PASSWORD (mínimo 12 caracteres) no ambiente.\n");
    exit(1);
}
require __DIR__ . '/../fullstack_mercado_twandi/backend/api/config/database.php';
inicializarBanco(conectarBanco());
fwrite(STDOUT, "Configuração concluída. Contas existentes foram preservadas.\n");

function inicializarBanco(PDO $pdo): void
{
    $schemaPath = __DIR__ . '/../fullstack_mercado_twandi/database/schema.sql';
    $schemaSql = file_get_contents($schemaPath);

    if ($schemaSql !== false) {
        $pdo->exec($schemaSql);
    }

    garantirColunaUsuariosAdmin($pdo);

    // Provisionamento explícito; nunca promove nem altera contas existentes.
    $email = getenv('SETUP_ADMIN_EMAIL') ?: '';
    $senhaAdmin = getenv('SETUP_ADMIN_PASSWORD') ?: '';
    $stmt = $pdo->prepare('SELECT id FROM usuarios WHERE email = :email');
    $stmt->execute([':email' => $email]);
    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare('INSERT INTO usuarios (nome, email, senha_hash, eh_admin) VALUES (:nome, :email, :senha_hash, 1)');
        $stmt->execute([
            ':nome' => 'Administrador local',
            ':email' => $email,
            ':senha_hash' => password_hash($senhaAdmin, PASSWORD_DEFAULT),
        ]);
    }

    $countProdutos = (int) $pdo->query('SELECT COUNT(*) FROM produtos')->fetchColumn();
    if ($countProdutos === 0) {
        $produtos = [
            ['Cesta Prime Mensal', 'Assinatura', 'Selecao mensal de produtos premium para sua casa.', 189.90, 'https://images.unsplash.com/photo-1542838132-92c53300491e?auto=format&fit=crop&w=900&q=80'],
            ['Kit Organico Essencial', 'Organicos', 'Frutas e vegetais sem agrotoxicos, colhidos na semana.', 119.50, 'https://images.unsplash.com/photo-1488459716781-31db52582fe9?auto=format&fit=crop&w=900&q=80'],
            ['Linha Gourmet Italiana', 'Importados', 'Massas, azeites e molhos selecionados para cozinha autoral.', 249.00, 'https://images.unsplash.com/photo-1473093226795-af9932fe5856?auto=format&fit=crop&w=900&q=80'],
            ['Selecao Cafes Especiais', 'Bebidas', 'Graos especiais torrados em micro-lotes.', 96.70, 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?auto=format&fit=crop&w=900&q=80'],
            ['Combo Bem-Estar', 'Saudavel', 'Proteinas, snacks naturais e itens funcionais.', 139.90, 'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=900&q=80'],
            ['Adega Smart Selection', 'Bebidas', 'Vinhos e harmonizacoes para jantares especiais.', 329.00, 'https://images.unsplash.com/photo-1510627498534-cf7e9002facc?auto=format&fit=crop&w=900&q=80']
        ];

        $stmt = $pdo->prepare(
            'INSERT INTO produtos (nome, categoria, descricao, preco, imagem, ativo) VALUES (:nome, :categoria, :descricao, :preco, :imagem, 1)'
        );

        foreach ($produtos as $produto) {
            $stmt->execute([
                ':nome' => $produto[0],
                ':categoria' => $produto[1],
                ':descricao' => $produto[2],
                ':preco' => $produto[3],
                ':imagem' => $produto[4],
            ]);
        }
    }
}

function garantirColunaUsuariosAdmin(PDO $pdo): void
{
    $stmt = $pdo->query("SHOW COLUMNS FROM usuarios LIKE 'eh_admin'");
    $coluna = $stmt->fetch();

    if (!$coluna) {
        $pdo->exec('ALTER TABLE usuarios ADD COLUMN eh_admin TINYINT(1) NOT NULL DEFAULT 0');
    }
}
