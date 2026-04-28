<?php

class AgendamentoController {

	private array $dados;

	public function index(){


        $from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		

         if(empty($from['cadastrar'])){
        
		$carregarView = new ConfigView("Views/Agendamento/cadastrar", "");
		$carregarView->renderizar();
           
        } else {

			$agendamento = new Agendamento();
            $agendamento->cadastrar($from);
        } 

	} 

	public function listar(){

		$agendamento = new Agendamento();
		$this->dados = $agendamento->listar();
		
		$carregarView = new ConfigView("Views/Agendamento/listarAgendamento", $this->dados);
		$carregarView->renderizar();
	}

	
	public function excluir($id){

		$agendamento = new Agendamento();
		$agendamento->deletar($id);
		
	}


	public function editar($id){

		$agendamento = new Agendamento();
		$pagamento = new Pagamento();
		$cliente = new Cliente();
		$artigo = new Artigo();



		$this->dados = $agendamento->detalhe($id);

		$from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		  
  
		   if(empty($from['editar'])){
		  
		  $carregarView = new ConfigView("Views/Agendamento/editar", $this->dados);
		  $carregarView->renderizar();
			 
		  } else {
  
			  
			  $cliente->update($from);
			  $artigo->update($from);
			  /* $agendamento->update($from); */
			  $pagamento->update($from);

		  } 
  
	  }

}
?>