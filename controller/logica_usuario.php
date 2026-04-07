<?php

//INICIA UMA SESSÃO
session_start();

function logaUsuario($id, $nome, $login, $email, $ativo, $troca, $perfil)
{

  $_SESSION['id_usuario'] = $id;
  $_SESSION['nome'] = $nome;
  $_SESSION['login'] = $login;
  $_SESSION['email'] = $email;
  $_SESSION['ativo'] = $ativo;
  $_SESSION['troca_senha'] = $troca;
  $_SESSION['perfil'] = $perfil;

  return true;
}

function verificaUsuario()
{
  if (!usuarioEstaLogado()) {

    Header("Location: ../../index.php?falhaDeSeguranca=true");

    die();
  }
}

function usuarioEstaLogado()
{

  return isset($_SESSION['login']);
}
function verificaPerfil()
{

  //$http_host = $_SERVER['HTTP_HOST'];

  if ($_SESSION['perfil'] != 'ADMINISTRADOR') {

    echo "<script> window.location.href = 'painel.php'; </script>";

    //Header("Location: http://$http_host");

    die();
  }
}

function usuarioLogado()
{
  return $_SESSION["login"];
}

function logout()
{

  session_destroy();
}
