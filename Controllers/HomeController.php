<?php

class HomeController {

	private array $dados;

	//Área Pública
	public function index(){

		
		$con = new Conexao();
		$this->conect = $con->conectar();

		$cod_a = filter_input_array(INPUT_GET, FILTER_DEFAULT);

		if(empty($cod_a['pesquisar'])){

		$carregarView = new ConfigView("Views/Restrita/index", "");
		$carregarView->renderizar();

		} else{

		
		$artigo = new Artigo();
		$this->dados = $artigo->pesquisar($cod_a['consulta']);

		$entrega = filter_input_array(INPUT_POST, FILTER_DEFAULT);


		if(empty($entrega['botao'])):

		$carregarView = new ConfigView("Views/Restrita/pesquisa", $this->dados);
		$carregarView->renderizar();
		
		else:

		$pedido = new Entrega();
		$pedido->atualizarEntrega($entrega);

		endif;


		}

	} 

	//Área de Login
	public function login(){


		$carregarView = new ConfigView("Views/Restrita/login", " ");
		$carregarView->renderizar();

	} 

	//Área administrativa
	public function home(){

		$agendamento = new Agendamento();
		$this->dados['a'] = $agendamento->listarPentendes();
		$pagamento = new Pagamento();
		$this->dados['p'] = $pagamento->listarPentendes();
		$entrega = new Entrega();
		$this->dados['ent'] = $entrega->listarPendentes();
		$artigo = new Artigo();
		$this->dados['art'] = $artigo->listarDisponiveis();

		$carregarView = new ConfigView("Views/Restrita/dashboard", $this->dados);
		$carregarView->renderizar();

	} 

	
	//Área para o agendamento
	public function agendamento(){

		$from = filter_input_array(INPUT_POST, FILTER_DEFAULT);

		if(empty($from['cadastrar'])){
        
		$carregarView = new ConfigView("Views/Restrita/reservation", " ");
		$carregarView->renderizar();
           
        } else {

			$agendamento = new Agendamento();
           	$agendamento->cadastrar($from);

		   //var_dump($from);
        } 
		

	}
	

/* 	public function agencia($p){

		$form = filter_input_array(INPUT_POST, FILTER_DEFAULT);

		if (isset($form['cadastrar'])) {

			$comprovativo = $_FILES['comprovativo'];

			//Uploads de ficheiros
			$arquivo = explode('.',$comprovativo['name']);
			if ($arquivo[sizeof($arquivo)-1] != 'pdf') {

				echo "não podemos continuar";

			} else{


				$agendamento = new Agendamento();
				$agendamento->cadastrar($this->dados);

			}

		}

	} */

//Função pra login do funcionanrio
public function entrar(){

	$con = new Conexao();
	$this->conect = $con->conectar();


	$func = filter_input_array(INPUT_POST, FILTER_DEFAULT);

	 if (isset($func['entrar'])) {

		$funcionario = new Funcionario();
		$this->dados['f'] = $funcionario->login($func);
 

		if(!empty($this->dados['f'])):

		session_start();

		extract($this->dados['f']);

		$_SESSION['id_f'] = $id_f;
		$_SESSION['nome'] = $nome_f;
		$_SESSION['email'] = $email_f;
		$_SESSION['acesso'] = $nivel_acesso;

		echo "<script>
		location.href='../HomeController/home';
		</script>";

		else:

		echo "Usuário não encontrado - [Senha/Email] Errado";

		endif;

	}

	}



}
?>