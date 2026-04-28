<?php

/**
 * 
 */
class Core {
	
	private string $url;
	private array $urlConjunto;
	private string $urlController;
	private string $urlMetodo;

	function __construct()
	{
		$this->run();
	}

//Método criado para configurar a URL amigável
	public function run(){

		//Se a URL não estiver vazia
		if(!empty(filter_input(INPUT_GET, "pag", FILTER_DEFAULT))){

			//Atribua os seus dados na variável
			$this->url = filter_input(INPUT_GET, "pag", FILTER_DEFAULT);

			//Criar um array quando as informações na URL forem separadas por um /
			$this->urlConjunto = explode("/", $this->url);

			//Se existir duas posições no array
			if(isset($this->urlConjunto[0]) and isset($this->urlConjunto[1])){
			//Um refere-se a classe
			$this->urlController = $this->urlConjunto[0];
			//Outro refere-se ao método
			$this->urlMetodo = $this->urlConjunto[1];

         } else {

     		$this->urlController = "Erro 404";
			$this->urlMetodo = "index";
		 }	

	} else {
			//Se a URL estiver vazia, então acessa a página principal
			$this->urlController = "HomeController";
			$this->urlMetodo = "index";
		}

}



//Método criado para carregar ou indicar as classes acessadas
public function carregar() {


				$classe = ucwords($this->urlController);
				$metodo = $this->urlMetodo;
				$carregarClasse = new $classe;


				if (isset($this->urlConjunto[2])) {
					$p = addslashes($this->urlConjunto[2]);


					$carregarClasse->$metodo($p);

				} else{

					$carregarClasse->$metodo();

				}


				//Verificando se o valor da url é número e passar ele como parâmetro no index
				/*if (is_numeric($this->urlMetodo)) {
					

					$url = addslashes($this->urlMetodo);

					var_dump($url);
					$carregarClasse->index($url);
					

				//Se não for numêrico carrega o método index vazio
				} else{

					$carregarClasse->index();
				}*/

			//endif;


				
				
		}

}

?>