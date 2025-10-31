<?php
session_start();
include_once __DIR__. '/../Modell/class_usuario.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $usuario = new Usuario();
    $cadastrar = $usuario->cadastrar_usuario($_POST['nome_usuario'], $_POST['email_usuario'], $_POST['senha_usuario'], $_POST['cadastro_usuario']);
    if($cadastrar == true){
    $_SESSION['usuario_cadastrado'] = "Cadastro realizado com sucesso!";
    header('location: /../pousada/index.php');
}else{
     $_SESSION['erro_cadastro_usuario'] = "Erro ao cadastrar usuário!";
    header('location: ../View/cadastrar_usuario_inicial.php');
}
}
?>