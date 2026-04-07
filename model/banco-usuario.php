<?php

// Logon de usuário

use Mpdf\Tag\S;

function buscaUsuario(PDO $conn, string $login, string $senha): ?array
{
    // Buscar somente pelo login
    $sql = $conn->prepare(
        "
        SELECT id_usuario, login, senha, nome, ativo, email, trocaSenha
         FROM tb_usuario 
         WHERE login = ? AND ativo = 1 
         LIMIT 1"
    );

    $sql->execute([$login]);
    $usuario = $sql->fetch(PDO::FETCH_ASSOC);

    // Login não encontrado
    if (!$usuario) {
        return null;
    }

    // Verifica a senha usando hash seguro
    if (!password_verify($senha, $usuario['senha'])) {
        return null;
    }

    return $usuario;
}


// Busca usuario pelo Id
function buscaUsuarioPorId(PDO $conn, int $id_usuario): ?array
{
    $sql = $conn->prepare(
        "
        SELECT id_usuario
         FROM tb_usuario 
         WHERE id_usuario = ? 
         LIMIT 1"
    );

    $sql->execute([$id_usuario]);
    $usuario = $sql->fetch(PDO::FETCH_ASSOC);

    // Usuário não encontrado
    if (!$usuario) {
        return null;
    }

    return $usuario;
}

// Busca perfil do usuário
function buscaUsuarioPerfil(PDO $conn, int $id_usuario): array
{
    $sql = $conn->prepare("
            SELECT 
            a.id_perfil AS id_perfil,
            a.id_usuario AS id_usuario,
            b.id_perfil AS id_perfil_usuario,
            b.nome AS perfil_usuario,
            u.nome AS nome_usuario,
            u.login AS login_usuario,
            u.email AS email_usuario,
            u.senha AS senha_usuario,
            u.trocaSenha AS troca_senha_usuario,
            u.ativo AS ativo_usuario

         FROM tb_usuario_perfil a
         INNER JOIN tb_perfil b ON a.id_perfil = b.id_perfil
         INNER JOIN tb_usuario u ON a.id_usuario = u.id_usuario
         WHERE a.id_usuario = ?
         
        ");

    $sql->execute([$id_usuario]);

    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

// Busca todos os usuários com seus perfis
function buscaTodosUsuarios(PDO $conn): array
{
    $sql = $conn->prepare("
            SELECT 
            a.id_perfil AS id_perfil,
            a.id_usuario AS id_usuario,
            b.nome AS perfil_usuario,
            u.nome AS nome_usuario,
            u.login AS login_usuario,
            u.email AS email_usuario,
            u.senha AS senha_usuario,
            u.trocaSenha AS troca_senha_usuario,
            u.ativo AS ativo_usuario

         FROM tb_usuario_perfil a
         INNER JOIN tb_perfil b ON a.id_perfil = b.id_perfil
         INNER JOIN tb_usuario u ON a.id_usuario = u.id_usuario
         ORDER BY id_usuario ASC
    ");

    $sql->execute();

    return $sql->fetchAll(PDO::FETCH_ASSOC);
}

// Remove usuário e perfil vinculado
function removeUsuario(PDO $conn, int $id_usuario): bool
{
    // Validação rápida
    if ($id_usuario <= 0) {
        return false;
    }

    $stmt = $conn->prepare('DELETE FROM tb_usuario WHERE id_usuario = ?');
    $stmt->execute([$id_usuario]);

    // Deletar perfil vinculado
    $stmtPerfil = $conn->prepare('DELETE FROM tb_usuario_perfil WHERE id_usuario = ?');
    $stmtPerfil->execute([$id_usuario]);

    // Confere linhas afetadas
    return $stmt->rowCount() > 0;
}

// Altera senha do usuário
function alteraSenhaUsuario(PDO $conn, string $login, string $senha): bool
{
    // Gera hash seguro da senha
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    $sql = $conn->prepare(
        "UPDATE tb_usuario 
         SET senha = ?, trocaSenha = 0 
         WHERE login = ?"
    );

    return $sql->execute([$hash, $login]);
}

function editaUsuario(
    PDO $conn,
    int $id_usuario,
    string $nome,
    string $login,
    string $senha,
    string $email,
    int $ativo,
    int $id_perfil
): bool {

    // 1. Atualizar dados básicos do usuário

    if($senha !== '') {
        // Atualiza com nova senha
        $senhaHash = password_hash($senha, PASSWORD_DEFAULT);
    } else {
        // Mantém a senha atual
        $stmt = $conn->prepare("SELECT senha FROM tb_usuario WHERE id_usuario = ?");
        $stmt->execute([$id_usuario]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        $senhaHash = $row['senha'] ?? '';   
    }

    $sql = $conn->prepare(
        "UPDATE tb_usuario 
         SET nome = ?, login = ?, email = ?, senha = ?, ativo = ?
         WHERE id_usuario = ?"
    );

    $ok = $sql->execute([$nome, $login, $email, $senhaHash, $ativo, $id_usuario]);
    if (!$ok) {
        return false;
    }

    // Atualiza perfil e unidade com funções auxiliares
    editaPerfilUsuario($conn, $id_usuario, $id_perfil);

    return true;
}

// Edita perfil do usuário
function editaPerfilUsuario(PDO $conn, int $id_usuario, int $id_perfil): bool
{
    // Atualizar perfil do usuário
    $sql = $conn->prepare("
        UPDATE tb_usuario_perfil 
        SET id_perfil = ?
        WHERE id_usuario = ?
    ");

    return $sql->execute([$id_perfil, $id_usuario]);
}

// Adiciona novo usuário e perfil vinculado
function adicionaUsuario(PDO $conn, string $nome, string $login, string $senha, string $email, int $ativo, int $perfil, string $dataCriacao): ?int
{
    // Validações básicas (refine conforme sua regra de negócio)
    if ($nome === '' || $login === '' || $senha === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return null;
    }

    // Hash seguro da senha (substitui SHA1)
    $hash = password_hash($senha, PASSWORD_DEFAULT);

    try {
        $conn->beginTransaction();

        // 1) Inserir usuário
        $sqlUsuario = $conn->prepare(
            'INSERT INTO tb_usuario (nome, login, senha, email, ativo, dataCriacao) VALUES (?, ?, ?, ?, ?, ?)'
        );
        $ok1 = $sqlUsuario->execute([$nome, $login, $hash, $email, $ativo, $dataCriacao]);

        if (!$ok1) {
            $conn->rollBack();
            return null;
        }

        // ID do usuário recém-criado
        $id_usuario = (int)$conn->lastInsertId();

        // 2) Vincular perfil
        $ok2 = adicionaPerfilUsuario($conn, $id_usuario, $perfil);
        if (!$ok2) {
            $conn->rollBack();
            return null;
        }

        $conn->commit();
        return $id_usuario;

    } catch (Throwable $e) {
        // Em produção, logue a exceção
        error_log('[adicionaUsuario] ' . $e->getMessage());
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        return null;
    }
}

/**
 * Vincula um perfil ao usuário.
 * Retorna true/false conforme sucesso.
 */
function adicionaPerfilUsuario(PDO $conn, int $id_usuario, int $perfil): bool
{
    $sql = $conn->prepare(
        'INSERT INTO tb_usuario_perfil (id_usuario, id_perfil) VALUES (?, ?)'
    );
    return $sql->execute([$id_usuario, $perfil]);
}


/*
function consultaEmail($conn, $email)
{

    $sql = $conn->prepare("SELECT * FROM tb_usuario WHERE email = '{$email}'");
    $sql->execute();
    $resultado = $sql->fetchAll();

    return ($resultado);
}

function recuperaSenhaUsuario($conn, $email, $senha)
{

    $senhaSha1 = sha1($senha);
    $sql = $conn->prepare("UPDATE tb_usuario SET senha = '$senhaSha1', troca_senha = 1 WHERE email = '$email'");
    $sql->execute();

    return;
}

function editaUnidadeUsuario($conn, $id_user, $codigo_unidade)
{

    $sql = $conn->prepare("DELETE FROM tb_usuario_unidade where id_usuario = {$id_user}");
    $sql->execute();

    $sql = $conn->prepare("INSERT INTO `tb_usuario_unidade` (`id_usuario`, `cod_unidade`) VALUES ('$id_user','$codigo_unidade')");
    $sql->execute();

    return TRUE;
}

function adicionaUnidadeUsuario($conn, $login, $cod_unidade)
{

    $sql = $conn->prepare("SELECT id_usuario FROM tb_usuario where login = '{$login}'");
    $sql->execute();
    $resultado = $sql->fetchAll();

    foreach ($resultado as $r) {
        $id_usuario = $r['id_usuario'];
    }

    $sql = $conn->prepare("INSERT INTO `tb_usuario_unidade` (`id_usuario`, `cod_unidade`) VALUES ('$id_usuario','$cod_unidade')");
    $sql->execute();

    return TRUE;
}

//ATUALIZA SENHA DO USUÁRIO DE ACORDO A DO PORTAL
function atualizaSenhaUsuarioPortal($conn, $login, $senha)
{
    $sql = $conn->prepare("UPDATE tb_usuario SET senha = '$senha' WHERE login = '$login'");
    $sql->execute();

    return TRUE;
}
*/
/*
function editaUltimoAcessoClienteEspecial($conn, $id, $nome, $ultimoAcesso){
	$query = "UPDATE empresas SET ultimoAcesso='$ultimoAcesso' WHERE id = '$id' and nome = '$nome'";
	return mysqli_query($conn, $query);
}

function editaUltimoAcessoCliente($conn, $empresa, $email, $ultimoAcesso){
	$query = "UPDATE usuarios_empresas SET ultimoAcesso='$ultimoAcesso' WHERE empresa = '$empresa' and email = '$email'";
	return mysqli_query($conn, $query);
}

function listaPerfil($conn, $email, $nome_usuario, $cnpj) {
    $usuarios = array();
    $resultado = mysqli_query($conn, "select * from empresas where email = '{$email}' and nome = '{$nome_usuario}' and cnpj = '{$cnpj}'");

    while($usuario = @mysqli_fetch_assoc($resultado)) {
        array_push($usuarios, $usuario);
    }

    return $usuarios;
}

function editaSenhaEmpresa($conn, $id, $nome, $senha, $mostraLogo, $editaAntes){
	$query = "UPDATE empresas SET senha='$senha', mostraLogo='$mostraLogo', edtAntImp='$editaAntes' WHERE id = '$id' and nome = '$nome'";
	return mysqli_query($conn, $query);
}
/*
function insereImgEmpresa($conn, $email, $nome, $img){
	$query = "INSERT INTO empresas (logotipo) VALUES ('$img') where email = '$email' and nome = '$nome'";
	return mysqli_query($conn, $query);
}


function insereLogoEmpresa($conn, $id, $logo){
	$query = "UPDATE empresas SET logotipo = '$logo' WHERE id = '$id'";
	return $resultado = mysqli_query($conn, $query);
}



function buscaUsuarioCliente($conn, $email, $senha) {
    $senhaMd5 = md5($senha);
    $query = "select * from usuarios_empresas where email='{$email}' and senha='{$senhaMd5}' and status='1'";
    $resultado = mysqli_query($conn, $query);
    $usuario = mysqli_fetch_assoc($resultado);
    return $usuario;
}

// Funções para usuário de empresas

function adicionaUsuario($conn, $cnpj, $editaEtq, $empresa, $nome, $email, $senha, $status) {
    $senhaMD5 = md5($senha); 
    $query = "INSERT INTO `usuarios_empresas`(`cnpj`, `editaEtq`, `empresa`, `nome`, `email`, `senha`, `permissao`, `status`) VALUES ('$cnpj', '$editaEtq', '$empresa', '$nome', '$email', '$senhaMD5', 0, '$status')";
    return mysqli_query($conn, $query);
}

function editaUsuario($conn, $id, $editaEtq, $nome, $senha, $status, $mostraLogo){
	$query = "UPDATE usuarios_empresas SET editaEtq='$editaEtq', nome='$nome', senha='$senha', status = '$status', mostraLogo = '$mostraLogo' WHERE id = '$id'";
	return mysqli_query($conn, $query);
}

function listaUsuarios($conn, $cnpj) {
    $usuarios = array();
    $resultado = mysqli_query($conn, "select * from usuarios_empresas where cnpj = '{$cnpj}'");

    while($usuario = @mysqli_fetch_assoc($resultado)) {
        array_push($usuarios, $usuario);
    }

    return $usuarios;
}

function listaUsuariosParaAdmin($conn) {
    $usuarios = array();
    $resultado = mysqli_query($conn, "select * from usuarios_empresas");

    while($usuario = mysqli_fetch_assoc($resultado)) {
        array_push($usuarios, $usuario);
    }

    return $usuarios;
}

*/
