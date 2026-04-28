<?php

class Conexao{

public $dbname = "lavandaria";
public $user_name = "root";
public $pswrd = "";
public $server_name = "localhost";
//public $port = 3306;
public $connect;

public function conectar() {
 try {

    $this->connect = new PDO("mysql:host=". $this->server_name .";dbname=" . $this->dbname, $this->user_name, $this->pswrd);

    return $this->connect;

 } catch (PDOException $erro) {

  
 }

}

}