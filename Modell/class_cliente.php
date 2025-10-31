<?php
include_once __DIR__. '/../App/class_conexao.php';

class Cliente{
    private $conexao;
    private $tabela = "tbl_clientes";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConexaoBanco();
    }
    public function cadastrar_cliente($nome_cliente, $cpf_cliente, $email_cliente, $cadastro_cliente){
    $sql = "INSERT INTO $this->tabela(nome_cliente, cpf_cliente, email_cliente, cadastro_cliente)VALUES(:nome_cliente, :cpf_cliente, :email_cliente, :cadastro_cliente)";
    $salva = $this->conexao->prepare($sql);
    $salva->bindParam(":nome_cliente", $nome_cliente);
    $salva->bindParam(":cpf_cliente", $cpf_cliente);
    $salva->bindParam(":email_cliente", $email_cliente);
    $salva->bindParam(":cadastro_cliente", $cadastro_cliente);
     if($salva->execute()){
        return true;
     }
    return false;
    }


    public function lista_clientes(){
        $sql = "SELECT * FROM $this->tabela";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public function busca_cliente($id_cliente){
        $sql = "SELECT * FROM $this->tabela WHERE id_cliente = :id_cliente";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam("id_cliente", $id_cliente);
        $busca->execute();
        return $busca->fetch(PDO::FETCH_ASSOC);
    }
    public function atualiza_cliente($id_cliente, $nome_cliente, $cpf_cliente, $email_cliente){
        $sql = "UPDATE $this->tabela SET nome_cliente=:nome_cliente, cpf_cliente=:cpf_cliente, email_cliente=:email_cliente  WHERE id_cliente = :id_cliente";
        $atualiza_cliente = $this->conexao->prepare($sql);
        $atualiza_cliente->bindParam(":id_cliente", $id_cliente);
        $atualiza_cliente->bindParam(":nome_cliente", $nome_cliente);
        $atualiza_cliente->bindParam(":cpf_cliente", $cpf_cliente);
        $atualiza_cliente->bindParam(":email_cliente", $email_cliente);
    
         if($atualiza_cliente->execute()){
            return true;
         }
        return false;
        }
        public function delete_cliente($id_cliente){
            $sql = "DELETE FROM $this->tabela  WHERE id_cliente = :id_cliente";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":id_cliente", $id_cliente);
            return $delete->execute();

        }

}
?>