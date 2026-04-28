<?php

/* require_once("./autoload.php"); */


class Entrega {

public object $conect;

public function cadastrar($dados) {

    session_start();

    $con = new Conexao();
    $this->conect = $con->conectar();

    $data_e = date('Y-m-d');
    $id_ar = addslashes($dados['id_ar']);
    $tipo_e = addslashes($dados['tipo_e']);
    $status_e = addslashes($dados['status_e']);

    if(isset($_SESSION['id_f'])):

            $idf = $_SESSION['id_f']; 
    else:
            $idf = 1; 
    endif;   

   $sql = "INSERT INTO tb_entrega (data_e, tipo_e, status_e, idar, id_fun ) VALUES (:d, :t, :s, :ida, :idf)";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":d", $data_e);
    $query->bindParam(":t", $tipo_e);
    $query->bindParam(":s", $status_e);
    $query->bindParam(":ida", $id_ar); 
    $query->bindParam(":idf", $idf);    
     if($query->execute()):

        if($status_e == "Concluído"):
        $artigo = new Artigo();
        $artigo->updateDisponibilidade($id_ar);
        endif;

        echo "<script> alert('Entrega feita com sucesso'); location.href='../listar'; </script>";

   else:

    echo "<script> alert('Erro na Entrega'); location.href='../listar'; </script>";
 endif;

//fim da função cadastrar
}


public function listar(){


    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "SELECT id_e, data_e, tipo_e, status_e, cod_agend, tipo_artigo, qtd_artigo, descricao_artigo, nome_c, telefone_c, nome_f FROM tb_entrega INNER JOIN tb_artigo ON idar=id_ar INNER JOIN tb_cliente ON idc=id_c INNER JOIN tb_funcionario ON id_fun=id_f"; 
    $cmd = $this->conect->prepare($sql);

    if($cmd->execute()):

        $dados = $cmd->fetchAll(PDO::FETCH_ASSOC);

        return $dados;

    endif;

//fim da função listar
}

public function listarPendentes(){


    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "SELECT count(id_e) as qtd_entrega FROM tb_entrega WHERE status_e='Não Concluído'"; 
    $cmd = $this->conect->prepare($sql);

    if($cmd->execute()):

        $dados = $cmd->fetchAll(PDO::FETCH_ASSOC);

        return $dados;

    endif;

//fim da função listar entregas não concluidas
}

public function detalhe($id){

    $con = new Conexao();
    $this->conect = $con->conectar();
 
    $sql = "SELECT id_e, data_e, tipo_e, status_e, cod_agend, tipo_artigo, qtd_artigo, descricao_artigo, nome_c, telefone_c, nome_f FROM tb_entrega INNER JOIN tb_artigo ON idar=id_ar INNER JOIN tb_cliente ON idc=id_c INNER JOIN tb_funcionario ON id_fun=id_f WHERE id_e=:id"; 

    $query = $this->conect->prepare($sql);
    $query->bindParam(":id", $id);
    
    if($query->execute()):

    $dados = $query->fetch(PDO::FETCH_ASSOC);
    return $dados;

    endif;

//fim da função detalhe
}

public function update($dados){
    session_start();

    $id = addslashes($dados['id_e']);
    $data_e = date('Y-m-d');
    $tipo_e = addslashes($dados['tipo_e']);
    $status_e = addslashes($dados['status_e']);

    
    if(isset($_SESSION['id_f'])):

            $id_fun = $_SESSION['id_f']; 
    else:
            $id_fun = 1; 
    endif;

    $con = new Conexao();

    $this->conect = $con->conectar();

    $sql = "UPDATE tb_entrega SET data_e=:d, tipo_e=:t, status_e=:s, id_fun=:f WHERE id_e=:id";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":id", $id);
    $query->bindParam(":d", $data_e);
    $query->bindParam(":t", $tipo_e);
    $query->bindParam(":s", $status_e);
    $query->bindParam(":f", $id_fun); 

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

public function atualizarEntrega($entrega){

    $id_ar = addslashes($entrega['id_ar']);
    $tipo_e = addslashes($entrega['tipo_e']);

    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "UPDATE tb_entrega SET tipo_e=:t WHERE idar=:id";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":id", $id_ar);
    $query->bindParam(":t", $tipo_e);


        if($query->execute()):

        //Certo
        echo "<script>
        alert('Pedido de Entrega ao domicílio feito com sucesso...');
        location.href='./';
        </script>";

   else:

    echo "<script>
        alert('Erro no pedido de Entrega');
        location.href='./';
        </script>";
 endif;

//fim da função atualizar
}

public function deletar($id){


    $con = new Conexao();

   $this->conect = $con->conectar();
 if ($id) {
      echo "<script>alert('Estas prestes a Eliminar Hóspede');
           </script>";

    $sql = "DELETE FROM tb_entrega WHERE id_e =:a";
    $cmd = $this->conect->prepare($sql);
    $cmd->bindParam(":a",$id);
    if($cmd->execute()):
        echo "<script>

                alert('Entrega deletado com sucesso');
                location.href='../listar';

             </script>";
    else:
        echo "<script>

                alert('Não foi possível deletar Entrega');
                location.href='../listar';

             </script>";
    endif;
} 
//fim da função deletar
}


//fim da classe principal
}
?> 