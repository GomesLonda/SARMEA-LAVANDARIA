<?php


/*



*/
	//pega a chamada de uma nova instância
	spl_autoload_register(function(string $nome_arquivo){

		if(file_exists('Controllers/'.$nome_arquivo.'.php')){
			require 'Controllers/'.$nome_arquivo.'.php';
		}elseif (file_exists('Core/'.$nome_arquivo.'.php')) {
			require 'Core/'.$nome_arquivo.'.php';
		} elseif (file_exists('Models/'.$nome_arquivo.'.php')) {
			require 'Models/'.$nome_arquivo.'.php';
		}

	});
?>