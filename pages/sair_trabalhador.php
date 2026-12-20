<?php
// ARQUIVO NOVO — encerra a sessão do trabalhador (botão "Sair" do cabeçalho).
// Antes só existia "sair" para o paciente.

session_start();

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

header('Location: acesso.php?aba=trabalhador');
exit;