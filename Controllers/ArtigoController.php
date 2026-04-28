<?php

class ArtigoController {

	private array $dados;

	public function index(){

        $from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		

         if(empty($from['cadastrar'])){
        
		$carregarView = new ConfigView("Views/Artigo/cadastrar", "");
		$carregarView->renderizar();
           
        } else {

			$artigo = new Artigo();
            $artigo->cadastrar($from);
        } 

	} 

	public function listar(){

		$artigo = new Artigo();
		$this->dados['ar'] = $artigo->listar();
		
		$carregarView = new ConfigView("Views/Artigo/listarArtigo", $this->dados);
		$carregarView->renderizar();
	}


		public function listarDisponiveis(){

		$artigo = new Artigo();
		$this->dados['ar'] = $artigo->listar();
		
		$carregarView = new ConfigView("Views/Artigo/listarArtigo", $this->dados);
		$carregarView->renderizar();
	}

	
	public function excluir($id){

		$artigo = new Artigo();
		$artigo->deletar($id);
		
	}


	public function editar($id){

		$artigo = new Artigo();
		$this->dados['ar'] = $artigo->detalhe($id);
  
		$from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		  
  
		   if(empty($from['editar'])){
		  
		  $carregarView = new ConfigView("Views/Artigo/editar", $this->dados);
		  $carregarView->renderizar();
			 
		  } else {
  
			  
			  $artigo->update($from);
		  } 
  
	  }


}
?>