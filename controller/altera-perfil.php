<?php

include_once '../model/conecta.php';
include_once '../model/banco-usuario.php';
#require 'envia-senha.php';

$id_usuario = $_POST['id_usuario'];
$nome_usuario = $_POST['nome_usuario'];
$login_usuario = $_POST['login_usuario'];
$senha_usuario = $_POST['senha_usuario'];
$email_usuario = $_POST['email_usuario'];
$ativo_usuario = $_POST['ativo_usuario'];
$perfil_usuario = $_POST['perfil_usuario'];

if ($ativo_usuario == 'on') {
	$ativo = 1;
} else {
	$ativo = 0;
}

if ($perfil_usuario == 'ADMINISTRADOR' || $perfil_usuario == '1') {
	$perfil = 1;
}

if ($perfil_usuario == 'COMUM' || $perfil_usuario == '2') {
	$perfil = 2;
}

if($id_usuario == 1 && $perfil != 1) {
	header("Location:../edita-usuario.php?id=$id_usuario&msg=erroPerfilAdmin");
	exit();
}	

if($id_usuario == 1 && $ativo != 1) {
	header("Location:../edita-usuario.php?id=$id_usuario&msg=erroPerfilAdmin");
	exit();
}

	try {
		$resposta = editaUsuario($conn, $id_usuario, $nome_usuario, $login_usuario, $senha_usuario, $email_usuario, $ativo, $perfil);
		header("Location:../edita-usuario.php?id=$id_usuario&msg=success");
	} catch (PDOException $e) {
		if ($e->getCode() === '23000') { // Código de erro para violação de chave única
			header("Location:../edita-usuario.php?id=$id_usuario&msg=erroDuplicidade");
		} else {
			header("Location:../edita-usuario.php?id=$id_usuario&msg=erro");
		}
		exit();
	}