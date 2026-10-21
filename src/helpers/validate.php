<?php

function validar_cadastro(array $dados): array
{
    $erros = [];

    $nome  = isset($dados['nome']) && is_string($dados['nome'])
        ? trim($dados['nome'])
        : '';

    $email = isset($dados['email']) && is_string($dados['email'])
        ? trim($dados['email'])
        : '';

    $senha = isset($dados['senha']) && is_string($dados['senha'])
        ? $dados['senha']
        : '';

    if ($nome === '') {
        $erros[] = 'O nome é obrigatório.';
    } elseif (mb_strlen($nome) < 2) {
        $erros[] = 'O nome deve ter pelo menos 2 caracteres.';
    }

    if ($email === '') {
        $erros[] = 'O e-mail é obrigatório.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'O e-mail informado não é válido.';
    }

    if ($senha === '') {
        $erros[] = 'A senha é obrigatória.';
    } elseif (strlen($senha) < 8) {
        $erros[] = 'A senha deve ter pelo menos 8 caracteres.';
    }

    return $erros;
}


function validar_login(array $dados): array
{
    $erros = [];

    $email = isset($dados['email']) && is_string($dados['email'])
        ? trim($dados['email'])
        : '';

    $senha = isset($dados['senha']) && is_string($dados['senha'])
        ? $dados['senha']
        : '';

    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um e-mail válido.';
    }

    if ($senha === '') {
        $erros[] = 'A senha é obrigatória.';
    }

    return $erros;
}