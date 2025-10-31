<?php
session_start();
include_once __DIR__. '/../Modell/class_quarto.php';
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id_quarto'])){
    $quarto = new Quarto();
    $atualiza = $quarto->atualiza_quarto($_POST['id_quarto'], $_POST['numero_quarto'], $_POST['valor_quarto'], $_POST['descricao_quarto']);
    if($atualiza == true){
    $_SESSION['quarto_atualizado'] = "Registro atualizado com sucesso!";
    header('location: ../View/quartos.php');
}else{
$_SESSION['erro_quarto_atualizado'] = "Erro ao atualizar esta registro";
    header('location: ../View/quartos.php');
}
}
?>