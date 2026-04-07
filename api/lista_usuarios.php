<?php
header("Content-Type: application/json; charset=utf-8");

require_once "../model/conecta.php"; // <-- use sua conexão PDO
require_once "../model/banco-usuario.php";

try {

    $usuarios = buscaTodosUsuarios($conn);

    echo json_encode([
        "sucesso" => true,
        "usuarios" => $usuarios
    ]);
} catch (Exception $e) {
    error_log("Erro ./api/lista_usuarios.php: " . $e->getMessage());
    echo json_encode([
        "sucesso" => false,
        "mensagem" => "Erro interno ao consultar usuários"
    ]);
}