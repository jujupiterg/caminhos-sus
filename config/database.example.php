<?php

// Configurações de exemplo do banco de dados
$host = "localhost";
$banco = "caminhos_sus";
$usuario = "SEU_USUARIO";
$senha = "SUA_SENHA";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$banco;charset=utf8mb4",
        $usuario,
        $senha
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $erro) {
    error_log("Erro ao conectar ao banco de dados.");
    http_response_code(500);
    exit("Não foi possível estabelecer conexão com o banco de dados.");
}