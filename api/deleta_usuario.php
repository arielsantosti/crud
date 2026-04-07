<?php
header("Content-Type: application/json; charset=utf-8");

require_once "../model/conecta.php"; // <-- use sua conexão PDO
require_once "../model/banco-usuario.php";

try {
    if (!isset($conn) || !($conn instanceof PDO)) {
        http_response_code(500);
        echo json_encode(['sucesso' => false, 'mensagem' => 'PDO não inicializado']);
        exit;
    }

    // 1) Validação do parâmetro id (via GET)
    $id = $_POST['id'] ?? null;
    if ($id === null || !ctype_digit((string)$id)) {
        http_response_code(400);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Parâmetro id inválido']);
        exit;
    }
    $id = (int)$id;

    // 2) (Opcional) Verifique existência antes de deletar (retorna 404 se não existir)
    $chk = buscaUsuarioPorId($conn, $id);

    if ($chk === null) {
        http_response_code(404);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Usuário não encontrado']);
        exit;
    }

    // 3) Delete com prepared statement
    $stmt = removeUsuario($conn, $id);

    // 4) Confirmação via rowCount (se necessário)
    if ($stmt->rowCount() === 0) {
        // Nenhuma linha afetada — pode ser concorrência/lock/trigger
        http_response_code(409);
        echo json_encode(['sucesso' => false, 'mensagem' => 'Não foi possível deletar (nenhuma linha afetada)']);
        exit;
    }

    echo json_encode(['sucesso' => true]);

} catch (Throwable $e) {
    error_log("./api/deleta_usuario.php: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro interno ao deletar usuário']);
}