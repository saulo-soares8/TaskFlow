
<?php

require_once __DIR__ . '/../../src/helpers/response.php';
require_once __DIR__ . '/../../src/helpers/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/models/Project.php';

verificar_autenticacao();

$userId = (int) $_SESSION['usuario_id'];
$model = new Project($pdo);
$metodo = $_SERVER['REQUEST_METHOD'];

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id === false || $id === null || $id <= 0) {
    json_response(false, 'ID do projeto inválido.', null, 400);
}

try {
    if ($metodo === 'GET') {

        $projeto = $model->buscarPorId($id, $userId);

        if ($projeto === null) {
            json_response(false, 'Projeto não encontrado.', null, 404);
        }

        json_response(true, 'Projeto encontrado.', $projeto, 200);

    } elseif ($metodo === 'PUT') {

        $corpo = file_get_contents('php://input');

        try {
            $dados = json_decode(
                $corpo,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $e) {
            json_response(false, 'JSON inválido.', null, 400);
        }

        if (!is_array($dados)) {
            json_response(false, 'Os dados enviados são inválidos.', null, 400);
        }

        $nome = $dados['nome'] ?? null;
        $descricao = $dados['descricao'] ?? null;
        $status = $dados['status'] ?? null;

        $erros = [];

        if (!is_string($nome)) {
            $erros[] = 'O nome do projeto é obrigatório.';
        } else {
            $nome = trim($nome);

            if ($nome === '' || mb_strlen($nome, 'UTF-8') > 150) {
                $erros[] = 'O nome deve ter entre 1 e 150 caracteres.';
            }
        }

        if ($descricao !== null && !is_string($descricao)) {
            $erros[] = 'A descrição deve ser um texto.';
        } elseif (is_string($descricao)) {
            $descricao = trim($descricao);

            if ($descricao === '') {
                $descricao = null;
            }
        }

        if (!is_string($status) || !in_array($status, ['ativo', 'arquivado'], true)) {
            $erros[] = 'O status deve ser ativo ou arquivado.';
        }

        if (!empty($erros)) {
            json_response(false, 'Dados inválidos.', ['erros' => $erros], 422);
        }

        $projeto = $model->atualizar(
            $id,
            $userId,
            $nome,
            $descricao,
            $status
        );

        if ($projeto === null) {
            json_response(false, 'Projeto não encontrado.', null, 404);
        }

        json_response(true, 'Projeto atualizado com sucesso.', $projeto, 200);

    } elseif ($metodo === 'DELETE') {

        $excluido = $model->deletar($id, $userId);

        if (!$excluido) {
            json_response(false, 'Projeto não encontrado.', null, 404);
        }

        json_response(true, 'Projeto excluído com sucesso.', null, 200);

    } else {

        header('Allow: GET, PUT, DELETE');

        json_response(false, 'Método não permitido.', null, 405);
    }

} catch (PDOException $e) {

    error_log($e->getMessage());

    if ($e->getCode() === '23503') {
        json_response(
            false,
            'Não é possível excluir este projeto porque existem registros relacionados.',
            null,
            409
        );
    }

    json_response(false, 'Erro interno do servidor.', null, 500);

} catch (RuntimeException $e) {

    error_log($e->getMessage());

    json_response(false, 'Erro interno do servidor.', null, 500);
}
