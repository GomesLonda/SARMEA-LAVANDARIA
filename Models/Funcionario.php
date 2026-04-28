<?php

require_once("./autoload.php");

class Funcionario {


public object $conect;

public function cadastrar($dados) {

    $nome = addslashes($dados['nome']);
    $email = addslashes($dados['email']);
    $telefone = addslashes($dados['telefone']);
    $senha = addslashes(md5($dados['senha']));
    $acesso = addslashes($dados['acesso']);
    $morada = addslashes($dados['morada']);

    $con = new Conexao();

    $this->conect = $con->conectar();

    $sql = "INSERT INTO tb_funcionario (nome_f, email_f, morada_f, telefone_f, nivel_acesso, senha) 
    VALUES (:n, :e, :m, :t, :a, :s)";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":n", $nome);
    $query->bindParam(":e", $email);
    $query->bindParam(":m", $morada);
    $query->bindParam(":t", $telefone);
    $query->bindParam(":a", $acesso);
    $query->bindParam(":s", $senha);

   if($query->execute()):

    echo "<script>
        alert('Cadastrado com sucesso');
       location.href='./listar';
        </script>";

   else:

    echo "<script>
        alert('Erro ao cadastrar');
        location.href='./cadastrar';
        </script>";
 endif;

//fim da função cadastrar
}


public function listar(){


    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "SELECT * FROM tb_funcionario"; 
    $cmd = $this->conect->prepare($sql);

    if($cmd->execute()):

        $dados = $cmd->fetchAll(PDO::FETCH_ASSOC);

        return $dados;

    endif;

//fim da função listar
}

public function detalhe($id){

    $con = new Conexao();
    $this->conect = $con->conectar();
 
    $sql = "SELECT * FROM tb_funcionario WHERE id_f=:id"; 

    $query = $this->conect->prepare($sql);
    $query->bindParam(":id", $id);
    
    if($query->execute()):

    $dados = $query->fetch(PDO::FETCH_ASSOC);
    return $dados;

    endif;

//fim da função detalhe
}

public function update($dados){

    $id = addslashes($dados['id']);
    $nome = addslashes($dados['nome']);
    $email = addslashes($dados['email']);
    $telefone = addslashes($dados['telefone']);
    $acesso = addslashes($dados['acesso']);
    $morada = addslashes($dados['morada']);

    $con = new Conexao();

    $this->conect = $con->conectar();

    $sql = "UPDATE tb_funcionario SET nome_f=:n, telefone_f=:t, morada_f=:m, nivel_acesso=:a, email_f=:e WHERE id_f=:id";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":id", $id);
    $query->bindParam(":n", $nome);
    $query->bindParam(":t", $telefone);
    $query->bindParam(":m", $morada);
    $query->bindParam(":a", $acesso);
    $query->bindParam(":e", $email);


        if($query->execute()):

        //Certo
        echo "<script>
        alert('Atualização feita com sucesso');
        location.href='../listar';
        </script>";

   else:

    echo "<script>
        alert('Erro ao atualizar');
        location.href='../listar';
        </script>";
 endif;

//fim da função atualizar
}

public function deletar($id){

    $con = new Conexao();

   $this->conect = $con->conectar();
 if ($id) {
      echo "<script>alert('Estas prestes a Eliminar Agência');
           </script>";

    $sql = "DELETE FROM tb_funcionario WHERE id_f =:a";
    $cmd = $this->conect->prepare($sql);
    $cmd->bindParam(":a",$id);
    if($cmd->execute()):
        echo "<script>

                alert('Usuário deletado com sucesso');
                location.href='../listar';

             </script>";
    else:
        echo "<script>

                alert('Não foi possível deletar a Usuário');
                location.href='../listar';

             </script>";
    endif;
} 
//fim da função deletar
}

//Funcao de login
public function login($func){
    
    $email = addslashes($func['email']);
    $senha = addslashes(md5($func['senha']));

    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "SELECT id_f FROM tb_funcionario WHERE email_f =:e"; 

    $query = $this->conect->prepare($sql);
    $query->bindParam(":e", $email);
    
    if($query->execute()){

    if($query->rowCount() == 1 ):

    $sql = "SELECT id_f, nome_f, nivel_acesso, email_f FROM tb_funcionario WHERE email_f =:e AND senha =:s"; 

    $query = $this->conect->prepare($sql);
    $query->bindParam(":e", $email);
    $query->bindParam(":s", $senha);
    
    if ($query->execute()) {
        
        $dados = $query->fetch(PDO::FETCH_ASSOC);
        
        return $dados;
    }
    
    endif;

    } else {

    print "<script> 
    Alert('Usuário não encontrado...')
    windows.location.href='../../login';
    </script>";
}

//Fim da função login
}


//fim da classe principal
}
?> 