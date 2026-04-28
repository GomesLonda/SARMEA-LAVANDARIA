<?php

require_once("./autoload.php");

class Pagamento {

public object $conect;

public function cadastrar($dados, $ida) {


    $data = date('Y-m-d');
    $valor_p = addslashes($dados['pagamento']);
    $forma = addslashes($dados['forma']);
    $id_a = addslashes($ida['id_a']);

    if(isset($_SESSION['id_f'])):

            $status = "Confirmado";
            $idf = addslashes($_SESSION['id_f']);
        else:

            $status = "Pendente";
            $idf = 1;

        endif;


    $con = new Conexao();

    $this->conect = $con->conectar();

    $sql = "INSERT INTO tb_pagamento (qtd_pagar, forma_p, status_p, data_p, ida, idf) VALUES (:v, :f, :s, :d, :id, :idf)";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":v", $valor_p);
    $query->bindParam(":f", $forma);
    $query->bindParam(":s", $status);
    $query->bindParam(":d", $data);
    $query->bindParam(":id", $id_a);
    $query->bindParam(":idf", $idf);
    //$query->execute(); 


   if($query->execute()):

      if(isset($_SESSION['id_f'])){

    echo "<script> alert('Cadastrado com sucesso'); location.href='./listar'; </script>";
   
      }else{

          /* echo "<script> alert('Cadastrado com sucesso'); location.href='../'; </script>"; */
      }



   else:

    echo "<script>
        alert('Erro ao cadastrar');

        </script>";
 endif;

//fim da função cadastrar
}


public function listar(){


    $con = new Conexao();

    $this->conect = $con->conectar();

    $sql = "SELECT id_p, qtd_pagar, forma_p, status_p, data_p, nome_f, codigo_a, nome_c FROM tb_pagamento INNER JOIN tb_funcionario ON idf=id_f INNER JOIN tb_agendamento ON ida=id_a INNER JOIN tb_cliente ON idc=id_c"; 
    $cmd = $this->conect->prepare($sql);

    if($cmd->execute()):

        $dados = $cmd->fetchAll(PDO::FETCH_ASSOC);

        return $dados;

    endif;

//fim da função listar
}

public function listarPentendes(){


    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "SELECT count(id_p) as qtd_pagamento FROM tb_pagamento WHERE status_p='Pendente'"; 
    $cmd = $this->conect->prepare($sql);

    if($cmd->execute()):

        $dados = $cmd->fetchAll(PDO::FETCH_ASSOC);

        return $dados;

    endif;

//fim da função listar pagamentos pendentes
}

public function detalhe($id){
    $con = new Conexao();
    $this->conect = $con->conectar();
 
    $sql = "SELECT id_p, ida, qtd_pagar, forma_p, status_p, data_p, nome_f, codigo_a, nome_c FROM tb_pagamento INNER JOIN tb_funcionario ON idf=id_f INNER JOIN tb_agendamento ON ida=id_a INNER JOIN tb_cliente ON idc=id_c WHERE id_p=:id  OR ida=:id"; 
    $query = $this->conect->prepare($sql);
    $query->bindParam(":id", $id);
    
    if($query->execute()):

    $dados = $query->fetch(PDO::FETCH_ASSOC);
    return $dados;

    endif;

//fim da função detalhe
}


public function update($dados){


    $con = new Conexao();
    $this->conect = $con->conectar();

    if(isset($dados['id_a'])){

        $id = addslashes($dados['id_a']);
        $valor_p = addslashes($dados['pagamento']);
        $forma = addslashes($dados['forma']);

        $sql = "UPDATE tb_pagamento SET qtd_pagar=:v, forma_p=:f WHERE ida=:id";
        $query = $this->conect->prepare($sql);
        $query->bindParam(":id", $id);
        $query->bindParam(":v", $valor_p);
        $query->bindParam(":f", $forma);
        $query->execute();

        echo "<script> alert(' Editado com sucesso'); location.href='../listar'; </script>";

    } else {
        session_start();

        $id = addslashes($dados['id_p']);
        $valor_p = addslashes($dados['pagamento']);
        $forma = addslashes($dados['forma']);
        $status_p = addslashes($dados['status_p']);
        $data = date('Y-m-d');
        $idf = addslashes($_SESSION['id_f']);

        $sql = "UPDATE tb_pagamento SET qtd_pagar=:v, forma_p=:f, status_p=:c, data_p=:d, idf=:idf WHERE id_p=:id";
        $query = $this->conect->prepare($sql);
        $query->bindParam(":id", $id);
        $query->bindParam(":v", $valor_p);
        $query->bindParam(":f", $forma);
        $query->bindParam(":d", $data);
        $query->bindParam(":c", $status_p);
        $query->bindParam(":idf", $idf);
        $query->execute();

        echo "<script> alert('Agendamento confirmado com sucesso'); location.href='../../AgendamentoController/listar'; </script>";
    }

}



public function deletar($id){


    $con = new Conexao();
   $this->conect = $con->conectar();
   
 if ($id) {


    $sql = "DELETE FROM tb_pagamento WHERE id_p =:a";
    $cmd = $this->conect->prepare($sql);
    $cmd->bindParam(":a",$id);
    if($cmd->execute()):
        echo "<script>

                alert('Pagamento deletado com sucesso');
                location.href='../listar';

             </script>";
    else:
        echo "<script>

                alert('Não foi possível deletar Pagamento');
                location.href='../listar';

             </script>";
    endif;
} 
//fim da função deletar
}

//fim da classe principal
}
?> 