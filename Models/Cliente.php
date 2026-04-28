<?php

require_once("./autoload.php");


class Cliente {

public object $conect;

public function cadastrar($dados) {

    $con = new Conexao();
    $this->conect = $con->conectar();


    $nome = addslashes($dados['nome']);
    $morada = addslashes($dados['morada']);
    $telefone = addslashes($dados['telefone']);
    $email = addslashes($dados['email']);    

    $sql = "INSERT INTO tb_cliente (nome_c, morada_c, telefone_c, email_c) VALUES (:n, :m, :t, :e)";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":n", $nome);
    $query->bindParam(":m", $morada);
    $query->bindParam(":t", $telefone);
    $query->bindParam(":e", $email);    
    $query->execute();
}

public function consultar($nome, $email) {

    $nome = addslashes($nome);
    $email = addslashes($email);

    $con = new Conexao();

    $this->conect = $con->conectar();

    $sql = "SELECT id_c FROM tb_cliente WHERE nome_c=:n AND email_c=:e";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":n", $nome);
    $query->bindParam(":e", $email);

       if($query->execute()):

        $dados = $query->fetch(PDO::FETCH_ASSOC);

        return $dados;

    endif;
}


public function listar(){


    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "SELECT * FROM tb_cliente"; 
    $cmd = $this->conect->prepare($sql);

    if($cmd->execute()):

        $dados = $cmd->fetchAll(PDO::FETCH_ASSOC);

        return $dados;

    endif;
}

public function detalhe($id){

    $con = new Conexao();
    $this->conect = $con->conectar();
 
    $sql = "SELECT * FROM tb_cliente WHERE id_c=:id "; 

    $query = $this->conect->prepare($sql);
    $query->bindParam(":id", $id);
    
    if($query->execute()):

    $dados = $query->fetch(PDO::FETCH_ASSOC);
    return $dados;

    endif;
}

public function update($dados){

    $id = addslashes($dados['id_c']);
    $nome = addslashes($dados['nome']);
    $morada = addslashes($dados['morada']);
    $telefone = addslashes($dados['telefone']);
    $email = addslashes($dados['email']); 


    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "UPDATE tb_cliente SET nome_c=:n, morada_c=:m, telefone_c=:t, email_c=:e WHERE id_c=:id";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":id", $id);
    $query->bindParam(":n", $nome);
    $query->bindParam(":m", $morada);
    $query->bindParam(":t", $telefone);
    $query->bindParam(":e", $email); 
    $query->execute();

    if(!isset($dados['id_a'])){

        echo "<script> alert('Atualização feita com sucesso'); location.href='../listar'; </script>";
    }

}

public function deletar($id){

    $con = new Conexao();
   $this->conect = $con->conectar();


    $sql = "DELETE FROM tb_cliente WHERE id_c =:a";
    $cmd = $this->conect->prepare($sql);
    $cmd->bindParam(":a",$id);
    if($cmd->execute()):

        echo "<script> alert('Cliente deletado com sucesso'); location.href='../listar'; </script>";
    else:
        echo "<script> alert('Não foi possível deletar Cliente'); location.href='../listar'; </script>";
    endif;

}

}
?> 