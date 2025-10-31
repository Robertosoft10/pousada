<?php
session_start();
include_once __DIR__. '/../Modell/class_quarto.php';
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $quarto = new Quarto();
    $cadastrar = $quarto->cadastrar_quarto($_POST['numero_quarto'], $_POST['valor_quarto'], $_POST['descricao_quarto'], $_POST['cadastro_quarto']);
    if($cadastrar == true){
   $_SESSION['quarto_cadastrado'] = "Cadastro realizado com sucesso!";
    header('location: ../View/quartos.php');
}else{
     $_SESSION['erro_cadastro_quarto'] = "Erro ao cadastrar quarto!";
    header('location: ../View/novo_quarto.php');
}
}
?>