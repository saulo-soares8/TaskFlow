
<?php
require_once __DIR__ . '/../../src/helpers/response.php';
require_once __DIR__ . '/../../src/helpers/auth.php';
require_once __DIR__ . '/../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    json_response(false, 'Método não permitido.', null, 405);
}

verificar_autenticacao();

try {
    $sql = 'SELECT id, nome, email, created_at FROM users';
    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $usuarios = $stmt->fetchAll();

    json_response(true, 'Usuários encontrados.', $usuarios, 200);
} catch (PDOException $e) {
    json_response(
        false,
        'Não foi possível consultar os usuários.',
        null,
        500
    );
}
