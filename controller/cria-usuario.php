<?php

require '../model/conecta.php';
require '../model/banco-usuario.php';
#require 'envia-senha.php';

$nome = $_POST['nome'];
$login = $_POST['login'];
$senha = $_POST['senha'];
$email = $_POST['email'];
$ativo = $_POST['ativo'];
$perfil = $_POST['perfil'];

if ($ativo == 'on') {
	$ativo = 1;
} else {
	$ativo = 0;
}

if ($perfil === '1' || $perfil === 'ADMINISTRADOR') {
	$perfil = 1;
}

if ($perfil == 'COMUM' || $perfil === '2') {
	$perfil = 2;
}

$dataCriacao = date('d-m-Y H:i:s');

if ($resposta = adicionaUsuario($conn, $nome, $login, $senha, $email, $ativo, $perfil, $dataCriacao)) {

	header("Location:../usuarios.php?l=$login&msg=success");
} else {

	header("Location:../cadastrar-usuario.php?l=$login&msg=erro");
}
