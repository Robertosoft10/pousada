<?php
session_start();
include_once __DIR__. '/../Modell/class_quarto.php';

if($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['id_quarto'])){
  $id_quarto = $_GET['id_quarto'];

  if(isset($_GET['id_quarto'])){
    include_once __DIR__. '/../App/conexao_pdo.php';
    $quarto = $_GET['id_quarto'];
    $sql_reserva = "DELETE FROM tbl_reservas WHERE quarto = '$quarto'";
    $delete_reserva = $conexao->prepare($sql_reserva);
    $delete_reserva->execute();

  $quarto = new Quarto();
  if($quarto->delete_quarto($id_quarto)){
    $_SESSION['registro_removido'] = "Registro excluido com sucesso!";
    header('location: ../View/quartos.php');
  }else{
     $_SESSION['erro_registro_removido'] = "Erro ao excluir este registro!";
    header('location: ../View/quartos.php');
  }
}
}
  ?>