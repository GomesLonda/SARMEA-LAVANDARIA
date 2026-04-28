<?php

class EntregaController {

	private array $dados;

	//Área Pública
	public function index($id_ar){

		$artigo = new Artigo();
       $this->dados['a'] = $artigo->detalhe($id_ar);

		$this->dados['ar'] = addslashes($id_ar);

        $from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		

         if(empty($from['cadastrar'])){
        
		$carregarView = new ConfigView("Views/Entrega/cadastrar", $this->dados);
		$carregarView->renderizar();
           
        } else {

			$entrega = new Entrega();
            $entrega->cadastrar($from);
        } 

	} 

	public function listar(){

		$entrega = new Entrega();
		$this->dados = $entrega->listar();
		
		$carregarView = new ConfigView("Views/Entrega/listarEntrega", $this->dados);
		$carregarView->renderizar();
	}

	
	public function excluir($id){

		$entrega = new Entrega();
		$entrega->deletar($id);
		
	}


	public function editar($id){

		$entrega = new Entrega();
		$this->dados = $entrega->detalhe($id);
  
		$from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		  
  
		   if(empty($from['editar'])){
		  
		  $carregarView = new ConfigView("Views/Entrega/editar", $this->dados);
		  $carregarView->renderizar();
			 
		  } else {
  
			  
			  $entrega->update($from);
		  } 
  
	  }


}
?>