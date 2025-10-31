<?php
session_start();
include_once __DIR__. '/../Modell/class_cliente.php';

if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id_cliente'])){
  $id_cliente = $_GET['id_cliente'];


  if(isset($_GET['id_cliente'])){
    include_once __DIR__. '/../App/conexao_pdo.php';
    $cliente  = $_GET['id_cliente'];
    $sql_preserva = "DELETE FROM tbl_reservas WHERE cliente = '$cliente'";
    $delete_reserva = $conexao->prepare($sql_preserva);
    $delete_reserva->execute();


  $cliente = new Cliente();
  if($cliente->delete_cliente($id_cliente)){
    $_SESSION['registro_removido'] = "Registro excluido com sucesso!";
    header('location: ../View/clientes.php');
  }else{
     $_SESSION['erro_registro_removido'] = "Erro ao excluir este registro!";
    header('location: ../View/clientes.php');
  }
}
}
  ?>