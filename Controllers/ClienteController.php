<?php

class ClienteController {

	private array $dados;

	//Área Pública
	public function index(){

        $from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		

         if(empty($from['cadastrar'])){
        
		$carregarView = new ConfigView("Views/Cliente/cadastrar", "");
		$carregarView->renderizar();
           
        } else {

			$cliente = new Cliente();
            $cliente->cadastrar($from);
        } 

	} 

	public function listar(){

		$cliente = new Cliente();
		$this->dados = $cliente->listar();
		
		$carregarView = new ConfigView("Views/Cliente/listarCliente", $this->dados);
		$carregarView->renderizar();
	}

	
	public function excluir($id){

		$cliente = new Cliente();
		$cliente->deletar($id);
		
	}


	public function editar($id){

		$cliente = new Cliente();
		$this->dados = $cliente->detalhe($id);
  
		$from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		  
  
		   if(empty($from['editar'])){
		  
		  $carregarView = new ConfigView("Views/Cliente/editar", $this->dados);
		  $carregarView->renderizar();
			 
		  } else {
  
			  
			  $cliente->update($from);
		  } 
  
	  }


}
?>