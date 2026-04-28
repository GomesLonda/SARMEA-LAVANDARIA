<?php

class PagamentoController {


	private array $dados;

	public function listar(){

		$pag = new Pagamento();
		$this->dados['p'] = $pag->listar();
		
		$carregarView = new ConfigView("Views/Pagamento/listarPagamento", $this->dados);
		$carregarView->renderizar();
	}

	
	public function excluir($id){

		$pag = new Pagamento();
		$pag->deletar($id);
		
	}

	public function editar($id){

		$pag = new Pagamento();
		$agend = new Agendamento();

		$this->dados['p'] = $pag->detalhe($id);
  
		$from = filter_input_array(INPUT_POST, FILTER_DEFAULT);
		  
  
		if(empty($from['editar'])){

		  $carregarView = new ConfigView("Views/Pagamento/editar", $this->dados);
		  $carregarView->renderizar();
			 
		} else {

			 $pag->update($from);


			  if($from['status_p']=="Confirmado"):
			  	$agend->updateAposAtualizacao($from);
			  endif;
		} 
  
	  }


}
?>