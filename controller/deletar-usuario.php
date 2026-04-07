<?php 

    include_once '../model/conecta.php';
    include_once '../model/banco-usuario.php';

    $id_usuario = $_GET['id'];

    if($id_usuario == 1) {
        header("Location:../usuarios.php?msg=erroRemoverAdmin");
        exit();
    }

    if (removeUsuario($conn, $id_usuario)) {
        header("Location:../usuarios.php?msg=deletado");
    } else {
        header("Location:../usuarios.php?msg=erroRemover");
    }   