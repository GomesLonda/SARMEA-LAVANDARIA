<?php

//require_once("./autoload.php");
 
class Artigo {

    public object $conect;

    public function cadastrar($dados, $codigo_a, $id_c) {
    
        $codigo =  addslashes($codigo_a); 
        $tipo_artigo = addslashes($dados['tipo']);
        $qtd_artigo = addslashes($dados['qtd_a']);
        $descricao_artigo = addslashes($dados['descricao_a']);
        $status_a = "Pendente";

        if(isset($_SESSION['id_f'])):

           $situacao_artigo = "Recebido"; 
        else:

            $situacao_artigo = "Pendente";

        endif;
           
        $idc = addslashes($id_c);

        $con = new Conexao();
        $this->conect = $con->conectar();
    
        $sql = "INSERT INTO tb_artigo (cod_agend, tipo_artigo, qtd_artigo, descricao_artigo, situacao_artigo, status_artigo, idc) VALUES (:c, :t, :q, :ds, :s, :st, :id)";
        $query = $this->conect->prepare($sql);
        $query->bindParam(":c", $codigo);
        $query->bindParam(":t", $tipo_artigo);
        $query->bindParam(":q", $qtd_artigo);
        $query->bindParam(":ds", $descricao_artigo);
        $query->bindParam(":s", $situacao_artigo);
        $query->bindParam(":st", $status_a);
        $query->bindParam(":id", $idc);
        $query->execute();

    //fim da função cadastrar
    }
    
    

    public function listar(){

        $con = new Conexao();

        $this->conect = $con->conectar();
    
        $sql = "SELECT id_ar, cod_agend, tipo_artigo, qtd_artigo, descricao_artigo, situacao_artigo, status_artigo, nome_c, telefone_c FROM tb_artigo INNER JOIN tb_cliente ON idc=id_c"; 
        $cmd = $this->conect->prepare($sql);
    
        if($cmd->execute()):
    
            $dados = $cmd->fetchAll(PDO::FETCH_ASSOC);
    
            return $dados;
    
        endif;
    
    //fim da função listar
    }

    public function listarDisponiveis(){

        $con = new Conexao();

        $this->conect = $con->conectar();
    
        $sql = "SELECT count(id_ar) as qtd_artigos FROM tb_artigo WHERE status_artigo='Disponível'"; 
        $cmd = $this->conect->prepare($sql);
    
        if($cmd->execute()):
    
            $dados = $cmd->fetchAll(PDO::FETCH_ASSOC);
    
            return $dados;
    
        endif;
    
    //fim da função listar artigos disponíveis
    }
    
    public function detalhe($id){
    
        $con = new Conexao();
        $this->conect = $con->conectar();
     
        $sql = "SELECT id_ar, cod_agend, tipo_artigo, qtd_artigo, descricao_artigo, situacao_artigo, status_artigo, nome_c FROM tb_artigo INNER JOIN tb_cliente ON idc=id_c WHERE id_ar=:id"; 
    
        $query = $this->conect->prepare($sql);
        $query->bindParam(":id", $id);
        
        if($query->execute()):
    
        $dados = $query->fetch(PDO::FETCH_ASSOC);
        return $dados;
    
        endif;
    
    //fim da função detalhe
    }

    public function consultar($id){

    $con = new Conexao();
    $this->conect = $con->conectar();
 
    $sql = "SELECT id_ar, cod_ar FROM tb_artigo WHERE codigo_a=:c"; 

    $query = $this->conect->prepare($sql);
    $query->bindParam(":c", $codigo);
    
    if($query->execute()):

    $dados = $query->fetch(PDO::FETCH_ASSOC);
    return $dados;

    endif;

//fim da função consultar
}


public function pesquisar($codigo){

    $con = new Conexao();
    $this->conect = $con->conectar();
 
    $codigo_ = addslashes($codigo);
    $sql = "SELECT id_ar, cod_agend, tipo_artigo, qtd_artigo, descricao_artigo, situacao_artigo, status_artigo, nome_c FROM tb_artigo INNER JOIN tb_cliente ON idc=id_c WHERE cod_agend=:c"; 

    $query = $this->conect->prepare($sql);
    $query->bindParam(":c", $codigo_);
    
    if($query->execute()):

    $dados = $query->fetch(PDO::FETCH_ASSOC);
    return $dados;

    endif;

//fim da função pesquisar
}

    public function update($dados){
        session_start();

        $con = new Conexao();
        $this->conect = $con->conectar();

        if(isset($dados['id_c'])){

            $id = addslashes($dados['id_c']);
            $tipo_artigo = addslashes($dados['tipo']);
            $qtd_artigo = addslashes($dados['qtd_a']);
            $descricao_artigo = addslashes($dados['descricao_a']);

            $sql = "UPDATE tb_artigo SET tipo_artigo=:t, qtd_artigo=:q, descricao_artigo=:ds WHERE idc=:id";
            $query = $this->conect->prepare($sql);
            $query->bindParam(":id", $id);
            $query->bindParam(":t", $tipo_artigo);
            $query->bindParam(":q", $qtd_artigo);
            $query->bindParam(":ds", $descricao_artigo);
            $query->execute();

        } else {

        $id = addslashes($dados['id_ar']);
        $tipo_artigo = addslashes($dados['tipo']);
        $qtd_artigo = addslashes($dados['qtd_a']);
        $descricao_artigo = addslashes($dados['descricao_a']);
        $status_artigo = addslashes($dados['status_a']);
        $situacao_artigo = addslashes($dados['situacao_a']);

        $sql = "UPDATE tb_artigo SET tipo_artigo=:t, qtd_artigo=:q, descricao_artigo=:ds, situacao_artigo=:s, status_artigo=:st WHERE id_ar=:id";
        $query = $this->conect->prepare($sql);
        $query->bindParam(":id", $id);
        $query->bindParam(":t", $tipo_artigo);
        $query->bindParam(":q", $qtd_artigo);
        $query->bindParam(":ds", $descricao_artigo);
        $query->bindParam(":s", $situacao_artigo);
        $query->bindParam(":st", $status_artigo);

        if($query->execute()):
            
            echo "<script> alert('Atualização feita com sucesso'); location.href='../listar'; </script>";
    
       else:
    
            echo "<script> alert('Erro ao atualizar'); location.href='../listar'; </script>";

     endif;

        }

    }
    

    public function deletar($id){

        $con = new Conexao();
       $this->conect = $con->conectar();
    
        $sql = "DELETE FROM tb_artigo WHERE id_ar =:a";
        $cmd = $this->conect->prepare($sql);
        $cmd->bindParam(":a",$id);
        if($cmd->execute()):
            echo "<script> alert('Artigo deletado com sucesso'); location.href='../listar'; </script>";
        else:
            echo "<script> alert('Não foi possível deletar a Artigo'); location.href='../listar'; </script>";
        endif;
    }
    
    public function updateDisponibilidade($idar){
    

        $con = new Conexao();
        $this->conect = $con->conectar();


            $id = addslashes($idar);
            $tipo_artigo = "Disponivel";

            $sql = "UPDATE tb_artigo SET status_artigo=:st WHERE id_ar=:id";
            $query = $this->conect->prepare($sql);
            $query->bindParam(":id", $id);
            $query->bindParam(":st", $tipo_artigo);
            $query->execute();

    }


    }
?> 