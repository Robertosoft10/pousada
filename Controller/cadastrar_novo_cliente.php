<?php
session_start();
include_once __DIR__. '/../Modell/class_cliente.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $cliente = new Cliente();
    $cadastrar = $cliente->cadastrar_cliente($_POST['nome_cliente'], $_POST['cpf_cliente'], $_POST['email_cliente'], $_POST['cadastro_cliente']);
    if($cadastrar == true){
   $_SESSION['cliente_cadastrado'] = "Cadastro realizado com sucesso!";
    header('location: ../View/clientes.php');
}else{
     $_SESSION['cliente_cadastrado_erro'] = "Erro ao cadastrar cliente!";
    header('location: ../View/novo_cliente.php');
}
}
?>