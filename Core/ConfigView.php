<?php

class ConfigView{

	private string $nome;
	private $dados = null;

	public function __construct($nome, $dados){

		$this->nome = $nome;
		$this->dados = $dados;


	}

	//Método para carregar a view
	public function renderizar(){

		//Se existir o ficheiro
		if (file_exists('../Lavandaria/'. $this->nome. '.php')) {
			
			//Então faz a inclusão dessa página 
			include '../Lavandaria/'. $this->nome.'.php';

		} else{

			echo "Erro Página não encontrada<br>";
			echo "Erro ao carregar a View: {$this->nome}";
     	}
	}

}


?>