<?php

$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '123456789';
$dbname = 'salaoalegria';

$conexao = new mysqli($dbHost, $dbUsername, $dbPassword, $dbname);

if ($conexao->connect_errno){
    die("Erro na conexao".$conexao->connect_error);
}

$email = $_POST['email'];
$senha = $_POST['senha'];

$sql = "SELECT * FROM usuario WHERE email='$email' AND senha='$senha'";

$resultado = $conexao->query($sql);

if($resultado->num_rows > 0){
    echo "Login realizado com sucesso";
}else{
    echo "Email ou senha incorretos";
}

$conexao->close();

?>