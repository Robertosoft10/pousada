<?php
session_start();
    include_once __DIR__. '/../App/conexao_pdo.php';
    $id_reserva = $_GET['id_reserva'];
    $sql_preserva = "DELETE FROM tbl_reservas WHERE id_reserva = '$id_reserva'";
    $delete_reserva = $conexao->prepare($sql_preserva);
    $delete_reserva->execute();
  if($delete_reserva == true){
    $_SESSION['registro_removido'] = "Registro excluido com sucesso!";
    header('location: ../View/reservas.php');
  }else{
     $_SESSION['erro_registro_removido'] = "Erro ao excluir este registro!";
    header('location: ../View/reservas.php');
  }
  ?>