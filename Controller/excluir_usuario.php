<?php
session_start();
include_once __DIR__. '/../Modell/class_usuario.php';

if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id_usuario'])){
  $id_usuario = $_GET['id_usuario'];
  $usuario = new Usuario();
  if($usuario->delete_usuario($id_usuario)){
    $_SESSION['registro_removido'] = "Registro excluido com sucesso!";
    header('location: ../View/usuarios.php');
  }else{
     $_SESSION['erro_registro_removido'] = "Erro ao excluir este registro!";
    header('location: ../View/usuarios.php');
  }
}
  ?>