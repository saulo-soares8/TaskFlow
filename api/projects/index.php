<?php

require_once __DIR__ . '/../../src/helpers/response.php';
require_once __DIR__ . '/../../src/helpers/auth.php';
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../src/models/Project.php';

verificar_autenticacao();

$userId = (int) $_SESSION['usuario_id'];
$model = new Project($pdo);
$metodo = $_SERVER['REQUEST_METHOD'];

try {
    if ($metodo === 'GET') {

        $projetos = $model->listar($userId);

        json_response(
            true,
            'Projetos encontrados',
            $projetos,
            200
        );

    } elseif ($metodo === 'POST') {

        $corpo = file_get_contents('php://input');

        try {
            $dados = json_decode(
                $corpo,
                true,
                512,
                JSON_THROW_ON_ERROR
            );
        } catch (JsonException $e) {
            json_response(false, 'JSON inválido', null, 400);
        }

        if (!is_array($dados)) {
            json_response(false, 'Os dados enviados são inválidos', null, 400);
        }

        $nome = $dados['nome'] ?? null;
        $descricao = $dados['descricao'] ?? null;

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

        if (!empty($erros)) {
            json_response(false, 'Dados inválidos', ['erros' => $erros], 422);
        }

        $projeto = $model->criar($nome, $descricao, $userId);

        json_response(
            true,
            'Projeto criado com sucesso',
            $projeto,
            201
        );

    } else {

        header('Allow: GET, POST');

        json_response(
            false,
            'Método não permitido',
            null,
            405
        );
    }

} catch (PDOException | RuntimeException $e) {

    error_log($e->getMessage());

    json_response(
        false,
        'Erro interno do servidor',
        null,
        500
    );
}