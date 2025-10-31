<?php
session_start();
include_once __DIR__. '/../Modell/class_cliente.php';
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_cliente'])){
    $cliente = new Cliente();
    $atualiza = $cliente->atualiza_cliente($_POST['id_cliente'], $_POST['nome_cliente'], $_POST['cpf_cliente'], $_POST['email_cliente']);
    if($atualiza == true){
    $_SESSION['cliente_atualizado'] = "Registro atualizado com sucesso!";
    header('location: ../View/clientes.php');
}else{
$_SESSION['erro_cliente_atualizado'] = "Erro ao atualizar esta registro";
    header('location: ../View/clientes.php');
}
}
?>