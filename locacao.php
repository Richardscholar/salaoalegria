<?php

$dbHost = 'localhost';
$dbUsername = 'root';
$dbPassword = '123456789';
$dbname = 'salaoalegria';

$conexao = new mysqli($dbHost, $dbUsername, $dbPassword, $dbname);

if ($conexao->connect_errno){
    die("Erro na conexao".$conexao->connect_error);
}

$idlocacao = $_POST['idlocacao'];
$statu = $_POST['statu'];
$observavcao = $_POST['observacao'];
$horario = $_POST['horario'];
$data_dia = $_POST['data_dia'];

$sql = "INSERT INTO formulario(idlocacao, statu, observacao, horario, data_dia) VALUES('$idlocacao','$statu','$observacao','$horario', '$data_dia')";

if ($conexao->query($sql) === true) {
    echo("Professores Cadastro com Sucesso");
} else {
    echo("Erro ao cadastrar");
}

$conexao->close();

?>