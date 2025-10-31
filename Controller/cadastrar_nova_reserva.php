<?php
session_start();
 include_once __DIR__. '/../App/conexao_pdo.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $cliente = $_POST['cliente'];
    $quarto = $_POST['quarto'];
    $tempo = $_POST['tempo'];
    $entrada = $_POST['entrada'];

    $sql = "INSERT INTO tbl_reservas (cliente, quarto, tempo, entrada)VALUE(:cliente, :quarto, :tempo, :entrada)";
    $cadastrar = $conexao->prepare($sql);
    $cadastrar->bindParam(":cliente", $cliente);
    $cadastrar->bindParam(":quarto", $quarto);
    $cadastrar->bindParam(":tempo", $tempo);
    $cadastrar->bindParam(":entrada", $entrada);
    $cadastrar->execute();
    if($cadastrar == true){
   $_SESSION['reserva_cadastrado'] = "Cadastro realizado com sucesso!";
   header('location: ../View/reservas.php');
}else{
     $_SESSION['erro_cadastro_reserva'] = "Erro ao cadastrar reserva!";
    header('location: ../View/reservas.php');
}
}
?>