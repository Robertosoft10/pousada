<?php
session_start();
include_once __DIR__. '/../App/conexao_pdo.php';

$id_reserva = $_POST['id_reserva'];
$cliente = $_POST['cliente'];
$quarto = $_POST['quarto'];
$tempo = $_POST['tempo'];



$sql = "UPDATE tbl_reservas SET cliente=:cliente, quarto=:quarto, tempo=:tempo  WHERE id_reserva = :id_reserva";


$atualiza = $conexao->prepare($sql);
$atualiza->bindParam(":id_reserva", $id_reserva);
$atualiza->bindParam(":cliente", $cliente);
$atualiza->bindParam(":quarto", $quarto);
$atualiza->bindParam(":tempo", $tempo);
$atualiza->execute();

  if($atualiza == true){
    $_SESSION['reserva_atualizado'] = "Registro atualizado com sucesso!";
    header('location: ../View/reservas.php');
}else{
$_SESSION['erro_reserva_atualizado'] = "Erro ao atualizar esta registro";
    header('location: ../View/reservas.php');
}
?>