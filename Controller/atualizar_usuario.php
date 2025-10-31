<?php
session_start();
include_once __DIR__. '/../Modell/class_usuario.php';
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_usuario'])){
    $usuario = new Usuario();
    $atualiza = $usuario->atualiza_usuario($_POST['id_usuario'], $_POST['nome_usuario'], $_POST['email_usuario'], $_POST['senha_usuario']);
    if($atualiza == true){
    $_SESSION['usuario_atualizado'] = "Registro atualizado com sucesso!";
    header('location: ../View/usuarios.php');
}else{
$_SESSION['erro_usuario_atualizado'] = "Erro ao atualizar esta registro";
    header('location: ../View/usuarios.php');
}
}
?>