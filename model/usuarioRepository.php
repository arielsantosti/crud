<?php

function usuarioRepository(PDO $conn): array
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
/*
function usuarioRepositoryExcel(PDO $conn): array
{
    $sql = $conn->prepare("SELECT id, nome, email, perfil, status, criado_em FROM usuarios ORDER BY id DESC");
    $sql->execute();
    return $sql->fetchAll(PDO::FETCH_ASSOC);
}
    */