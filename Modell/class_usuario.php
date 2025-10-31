<?php
include_once __DIR__. '/../App/class_conexao.php';

class Usuario{
    private $conexao;
    private $tabela = "tbl_usuarios";

    public function __construct(){
        $database = new Database();
        $this->conexao = $database->getConexaoBanco();
    }
    public function cadastrar_usuario($nome_usuario, $email_usuario, $senha_usuario, $cadastro_usuario){
    $senha_usuario = password_hash($senha_usuario, PASSWORD_DEFAULT);
    $sql = "INSERT INTO $this->tabela(nome_usuario, email_usuario, senha_usuario, cadastro_usuario)VALUES(:nome_usuario, :email_usuario, :senha_usuario, :cadastro_usuario)";
    $salva = $this->conexao->prepare($sql);
    $salva->bindParam(":nome_usuario", $nome_usuario);
    $salva->bindParam(":email_usuario", $email_usuario);
    $salva->bindParam(":senha_usuario", $senha_usuario);
    $salva->bindParam(":cadastro_usuario", $cadastro_usuario);
     if($salva->execute()){
        return true;
     }
    return false;
    }

    public function login($nome_usuario, $senha_usuario){
        $sql = "SELECT * FROM $this->tabela WHERE nome_usuario = :nome_usuario";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam(":nome_usuario", $nome_usuario);
        $busca->execute();

        $usuario = $busca->fetch(PDO::FETCH_ASSOC);
        if($usuario && password_verify($senha_usuario, $usuario['senha_usuario'])){
            session_start();
            $_SESSION['nome_usuario'] = $usuario['nome_usuario'];
            $_SESSION['email_usuario'] = $usuario['email_usuario'];
            $_SESSION['senha_usuario'] = $usuario['senha_usuario'];
            $_SESSION['cadastro_usuario'] = $usuario['cadastro_usuario'];
            $_SESSION['id_usuario'] = $usuario['id_usuario'];
            return true;
        }
        return false;
    }
    public function lista_usuarios(){
        $sql = "SELECT * FROM $this->tabela";
        $lista = $this->conexao->prepare($sql);
        $lista->execute();
        return $lista->fetchAll(PDO::FETCH_ASSOC);
    }
    public function busca_usuario($id_usuario){
        $sql = "SELECT * FROM $this->tabela WHERE id_usuario = :id_usuario";
        $busca = $this->conexao->prepare($sql);
        $busca->bindParam("id_usuario", $id_usuario);
        $busca->execute();
        return $busca->fetch(PDO::FETCH_ASSOC);
    }
    public function atualiza_usuario($id_usuario, $nome_usuario, $email_usuario, $senha_usuario){
        $senha_usuario = password_hash($senha_usuario, PASSWORD_DEFAULT);
        $sql = "UPDATE $this->tabela SET nome_usuario=:nome_usuario, email_usuario=:email_usuario, senha_usuario=:senha_usuario  WHERE id_usuario = :id_usuario";
        $atualiza_usuario = $this->conexao->prepare($sql);
        $atualiza_usuario->bindParam(":id_usuario", $id_usuario);
        $atualiza_usuario->bindParam(":nome_usuario", $nome_usuario);
        $atualiza_usuario->bindParam(":email_usuario", $email_usuario);
        $atualiza_usuario->bindParam(":senha_usuario", $senha_usuario);
    
         if($atualiza_usuario->execute()){
            return true;
         }
        return false;
        }
        public function delete_usuario($id_usuario){
            $sql = "DELETE FROM $this->tabela  WHERE id_usuario = :id_usuario";
            $delete = $this->conexao->prepare($sql);
            $delete->bindParam(":id_usuario", $id_usuario);
            return $delete->execute();

        }

}
?>