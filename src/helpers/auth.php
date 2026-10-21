
<?php

require_once __DIR__ . '/response.php';

function verificar_autenticacao(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    if (empty($_SESSION['usuario_id'])) {
        json_response(
            false,
            'Você precisa fazer login para acessar este recurso.',
            null,
            401
        );
    }
}
