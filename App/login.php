<?php
session_start();
include_once __DIR__. '/../Modell/class_usuario.php';
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $usuario = new Usuario();
    if($usuario->login($_POST['nome_usuario'], $_POST['senha_usuario'])){
         $_SESSION['usuario_logado'] = "Usuário logado com sucesso!";
        header('location: ../View/reservas.php');
        exit();
    }else{
        $_SESSION['login_erro'] = "Usuário ou senha invalidos!";
        header('location: /../pousada/index.php');
        exit();
    }
}
?>