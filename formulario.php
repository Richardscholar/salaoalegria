<?php

$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '123456789';
$dbname = 'salaoalegria';

$conexao = new mysqli($dbHost, $dbUsername, $dbPassword, $dbname);

if ($conexao->connect_errno){
    die("Erro na conexao".$conexao->connect_error);
}

$nome = $_POST['nome'];
$telefone = $_POST['telefone'];
$email = $_POST['email'];
$cpf = $_POST['cpf'];
$datas = $_POST['datas'];

$sql = "INSERT INTO formulario(nome, telefone, email, cpf, datas) VALUES('$nome','$telefone','$email', '$cpf', '$datas')";

if ($conexao->query($sql) === true) {
    echo("Professores Cadastro com Sucesso");
} else {
    echo("Erro ao cadastrar");
}

$conexao->close();

?>