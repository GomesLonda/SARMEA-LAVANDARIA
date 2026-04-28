<?php

/* require_once("./autoload.php"); */

class Agendamento {

public object $conect;

public function cadastrar($dados) {

    session_start();

    $con = new Conexao();
    $this->conect = $con->conectar();


    $cl = new Cliente();
    $cl->cadastrar($dados);

    $nome = addslashes($dados['nome']);
    $email = addslashes($dados['email']);
   
    if(!empty($nome) and !empty($email)){


        $idcl = $cl->consultar($nome, $email);
        extract($idcl);
        $id = $id_c;

        $data_a = date('Y-m-d');
        $codigo_a = "AG". $id ."-".date('d'); 

        $artigo = new Artigo();
        $artigo->cadastrar($dados, $codigo_a, $id);


        if(isset($_SESSION['id_f'])):

            $status = "Confirmado";
            $idf = addslashes($_SESSION['id_f']);
        else:

            $status = "Pendente";
            $idf = 1;

        endif;

        $sql = "INSERT INTO tb_agendamento (codigo_a, data_a, status_a, idc, idf) VALUES (:c, :d, :s, :id, :idf)";
        $query = $this->conect->prepare($sql);
        $query->bindParam(":c", $codigo_a);
        $query->bindParam(":d", $data_a);
        $query->bindParam(":s", $status);
        $query->bindParam(":id", $id);
        $query->bindParam(":idf", $idf);

        if($query->execute()):

            $agendamento = new Agendamento();
            $ag = $agendamento->consultar($codigo_a);

            $pag = new Pagamento();
            $pag->cadastrar($dados, $ag);

        if(isset($_SESSION['id_f'])){

        //echo "<script> alert('Agendamento feito com sucesso...'); location.href='./listar'; </script>";

        } else {

            echo "<script> alert('Agendado com sucesso! Código de agendamento: '+ ' $codigo_a ' + '. Nome: ' + ' $nome ' + '. Conservar o seu código antes de atualizar a página!' ); location.href='../'; </script>";
        }

   else:

        echo "<script> alert('Erro no Agendamento'); location.href='../listar'; </script>";
 endif;
    }

//fim da função cadastrar
}

public function listar(){

    $con = new Conexao();

    $this->conect = $con->conectar();

    $sql = "SELECT id_a, codigo_a, data_a, status_a, id_c, nome_c, telefone_c, morada_c, id_ar, tipo_artigo, qtd_artigo, descricao_artigo, nome_f FROM tb_agendamento INNER JOIN tb_funcionario ON id_f=idf INNER JOIN tb_cliente ON idc=id_c INNER JOIN tb_artigo as art ON art.idc=id_c"; 
    $cmd = $this->conect->prepare($sql);

    if($cmd->execute()):

        $dados = $cmd->fetchAll(PDO::FETCH_ASSOC);

        return $dados;

    endif;

//fim da função listar
}

public function consultar($codigo_a){

    $codigo = addslashes($codigo_a);

    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "SELECT id_a FROM tb_agendamento WHERE codigo_a=:c";
    $cmd = $this->conect->prepare($sql);
    $cmd->bindParam(":c", $codigo);
    
    if($cmd->execute()):

        $dados = $cmd->fetch(PDO::FETCH_ASSOC);

        return $dados;

    else:

        echo "<script> alert('Agendamento não encontrado'); location.href='../index'; </script>";

    endif;

//fim da função consultar agendamento
}

public function listarPentendes(){

    $con = new Conexao();

    $this->conect = $con->conectar();

    $sql = "SELECT count(id_a) as qtd_pendentes FROM tb_agendamento WHERE status_a='Pendente'";
    $cmd = $this->conect->prepare($sql);

    if($cmd->execute()):

        $dados = $cmd->fetchAll(PDO::FETCH_ASSOC);

        return $dados;

    endif;

//fim da função listar agendamentos pendentes
}

public function detalhe($id){

    $id = addslashes($id);

    $con = new Conexao();
    $this->conect = $con->conectar();

    $sql = "SELECT id_a, codigo_a, data_a, status_a, id_c, nome_c, email_c, telefone_c, morada_c, id_ar, tipo_artigo, qtd_artigo, descricao_artigo, data_p, qtd_pagar, forma_p FROM tb_agendamento INNER JOIN tb_pagamento ON ida=id_a INNER JOIN tb_cliente ON idc=id_c INNER JOIN tb_artigo as art ON art.idc=id_c WHERE id_a=:id"; 
    $cmd = $this->conect->prepare($sql);
    $cmd->bindParam(":id", $id);
    if($cmd->execute()):

        $dados = $cmd->fetch(PDO::FETCH_ASSOC);

        return $dados;

    endif;
}

public function deletar($id){

    $con = new Conexao();
   $this->conect = $con->conectar();

    $sql = "DELETE FROM tb_agendamento WHERE id_a =:a";
    $cmd = $this->conect->prepare($sql);
    $cmd->bindParam(":a",$id);

    if($cmd->execute()):
        echo "<script>

                alert('Agendamento deletada com sucesso');
                location.href='../listar';

             </script>";
    else:
        echo "<script>

                alert('Não foi possível deletar a Agendamento');
                location.href='../listar';

             </script>";
    endif;
}

public function updateAposAtualizacao($dados){
 session_start();

    $id = addslashes($dados['cod_a']);
    $idf = $_SESSION['id_f'];
    $status_agendamento = "Confirmado";

    $con = new Conexao();

    $this->conect = $con->conectar();

    $sql = "UPDATE tb_agendamento SET status_a=:s, idf=:idf WHERE codigo_a=:c";
    $query = $this->conect->prepare($sql);
    $query->bindParam(":c", $id);
    $query->bindParam(":s", $status_agendamento);
    $query->bindParam(":idf", $idf);
    $query->execute();

 

}

//fim da classe principal
}
?> 