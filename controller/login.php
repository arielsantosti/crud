<?php   

	include('../model/conecta.php');
  	include('../model/banco-usuario.php');
  	include('logica_usuario.php');

  	$resultado = buscaUsuario($conn, $_POST["login"], $_POST["senha"]);

	$id_usuario = $resultado["id_usuario"];
	$nome = $resultado["nome"];
	$login = $resultado["login"];
	$email = $resultado["email"];
	$ativo =  $resultado["ativo"];
	$troca = $resultado["trocaSenha"];

	if($resultado == null){

		header("Location: ../index.php?login=0");

		die();
	}

	$resultadoPerfil = buscaUsuarioPerfil($conn, $id_usuario);
	$perfil = $resultadoPerfil[0]['perfil_usuario'];

	if($resultadoPerfil == null){

		header("Location: ../index.php?login=0");

	}else{

			if(logaUsuario($id_usuario, $nome, $login, $email, $ativo, $troca, $perfil)){
				//echo 'Certo';
			}else{echo 'Erro';}

			if($troca == '1'){
				
				header("Location: ../trocar-senha.php");
			}else{

				header("Location: ../painel.php");
			}
				
	}

	die();
	
	?>