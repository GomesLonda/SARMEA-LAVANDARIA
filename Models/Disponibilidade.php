<?php

require_once("./autoload.php");
//Classe principal 
class Disponibilidade {


public object $conect;

public function cadastrar($id_art) {

    $situacao_d = "Pendente";
    $status_d = "Pendente";
    $ida = addslashes($id_a);

    $con = new Conexao();

    $this->conect = $con->conectar();

    $sql = "INSERT INTO tb_disponibilidade (status_d, situacao_d, id_agend) 
    VALUES (:s, :si, :id)";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":s", $status_d);
    $query->bindParam(":si", $situacao_d);
    $query->bindParam(":id", $ida);
    $query->execute();


//fim da função cadastrar
}

public function listar(){

    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "SELECT id, status_d, situacaao_d, codigo_a FROM tb_disponibilidade INNER JOIN tb_agendamento ON id_agend=id_a"; 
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
 
    $sql = "SELECT id, status_d, situacaao_d, codigo_a FROM tb_disponibilidade INNER JOIN tb_agendamento ON id_agend=id_a WHERE id=:id_d "; 

    $query = $this->conect->prepare($sql);
    $query->bindParam(":id_d", $id);
    
    if($query->execute()):

    $dados = $query->fetch(PDO::FETCH_ASSOC);
    return $dados;

    endif;

//fim da função detalhe
}

//método para atualizar dados no banco de dados
public function update($dados){

    $id = addslashes($dados['id']);
    $status_d = addslashes($dados['status_d']);
    $situacao_d = addslashes($dados['situacao_d']);
  
    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "UPDATE tb_disponibilidade SET status_d=:s, situacao_d=:si WHERE id=:id_d";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":id_d", $id);
    $query->bindParam(":s", $status_d);
    $query->bindParam(":si", $situacao_d);

        if($query->execute()):

        //Certo
        echo "<script>
        alert('Atualização feita com sucesso');
        location.href='../listar';
        </script>";

   else:

    echo "<script>
        alert('Erro ao atualizar');

        </script>";
 endif;

//fim da função atualizar
}

public function deletar($id){

    $con = new Conexao();

   $this->conect = $con->conectar();
if ($id) {
      echo "<script>alert('Estas prestes a Eliminar Disponibilidade');
           </script>";

    $sql = "DELETE FROM tb_disponibilidade WHERE id =:a";
    $cmd = $this->conect->prepare($sql);
    $cmd->bindParam(":a",$id);
    if($cmd->execute()):
        echo "<script>

                alert('disponibilidade deletada com sucesso');
                location.href='../listar';

             </script>";
    else:
        echo "<script>

                alert('Não foi possível deletar disponibilidade');
                location.href='../listar';

             </script>";
    endif;
} 
//fim da função deletar
}

//fim da classe principal
}
?> 