<?php

$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '123456789';
$dbname = 'salaoalegria';

$conexao = new mysqli($dbHost, $dbUsername, $dbPassword, $dbname);

if ($conexao->connect_errno){
    die("Erro na conexao".$conexao->connect_error);
}

$idusuario = $_POST['idusuario'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$senha = $_POST['senha'];

$sql = "INSERT INTO usuario(idusuario, email, telefone, senha) VALUES('$idusuario','$email','$telefone','$senha')";

if ($conexao->query($sql) === true) {
    echo("Professores Cadastro com Sucesso");
} else {
    echo("Erro ao cadastrar");
}

$conexao->close();

?>