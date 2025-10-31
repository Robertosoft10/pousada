<?php
include_once __DIR__. '/../App/class_conexao.php';

class Quarto{
    private $conexao;
    private $tabela = "tbl_quartos";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConexaoBanco();
    }
    public function cadastrar_quarto($numero_quarto, $valor_quarto, $descricao_quarto, $cadastro_quarto){
    $sql = "INSERT INTO $this->tabela(numero_quarto, valor_quarto, descricao_quarto, cadastro_quarto)VALUES(:numero_quarto, :valor_quarto, :descricao_quarto, :cadastro_quarto)";
    $salva = $this->conexao->prepare($sql);
    $salva->bindParam(":numero_quarto", $numero_quarto);
    $salva->bindParam(":valor_quarto", $valor_quarto);
    $salva->bindParam(":descricao_quarto", $descricao_quarto);
    $salva->bindParam(":cadastro_quarto", $cadastro_quarto);
     if($salva->execute()){
        return true;
     }
    return false;
    }


    public function lista_quartos(){
        $sql = "SELECT * FROM $this->tabela";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public function busca_quarto($id_quarto){
        $sql = "SELECT * FROM $this->tabela WHERE id_quarto = :id_quarto";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam("id_quarto", $id_quarto);
        $busca->execute();
        return $busca->fetch(PDO::FETCH_ASSOC);
    }
    public function atualiza_quarto($id_quarto, $numero_quarto, $valor_quarto, $descricao_quarto){
        $sql = "UPDATE $this->tabela SET numero_quarto=:numero_quarto, valor_quarto=:valor_quarto, descricao_quarto=:descricao_quarto WHERE id_quarto = :id_quarto";
        $atualiza_quarto = $this->conexao->prepare($sql);
        $atualiza_quarto->bindParam(":id_quarto", $id_quarto);
        $atualiza_quarto->bindParam(":numero_quarto", $numero_quarto);
        $atualiza_quarto->bindParam(":valor_quarto", $valor_quarto);
        $atualiza_quarto->bindParam(":descricao_quarto", $descricao_quarto);
         if($atualiza_quarto->execute()){
            return true;
         }
        return false;
        }
        public function delete_quarto($id_quarto){
            $sql = "DELETE FROM $this->tabela  WHERE id_quarto = :id_quarto";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":id_quarto", $id_quarto);
            return $delete->execute();

        }

}
?>