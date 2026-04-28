<?php

class FuncionarioController {

	private array $dados;

	public function index(){

        $from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		

         if(empty($from['cadastrar'])){
        
		$carregarView = new ConfigView("Views/Funcionario/cadastrar", "");
		$carregarView->renderizar();
           
        } else {

			$funcionario = new Funcionario();
            $funcionario->cadastrar($from);
        } 

	} 

	public function listar(){

		$user = new Funcionario();
		$this->dados = $user->listar();
		
		$carregarView = new ConfigView("Views/Funcionario/listarFuncionario", $this->dados);
		$carregarView->renderizar();
	}

	
	public function excluir($id){

		$user = new Funcionario();
		$user->deletar($id);
		
	}


	public function editar($id){

		$funcionario = new Funcionario();
		$this->dados = $funcionario->detalhe($id);
  
		$from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		  
  
		if(empty($from['editar'])){
		  
		  $carregarView = new ConfigView("Views/Funcionario/editar", $this->dados);
		  $carregarView->renderizar();
			 
		  } else {
  
			  
			  $funcionario->update($from);
		  } 
  
	  }

//Função para LogOut
public function logout(){
session_start();

session_unset();
session_destroy();

header("Location: ../");

}


}
?>