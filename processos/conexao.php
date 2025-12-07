<?php
$host = "localhost";
$user = "root";
$pass = "";
$banco = "opinashop";

$conexao = new mysqli($host, $user, $pass, $banco);

if($conexao->connect_error){
    die("Falha na conexão: " . $conexao->connect_error);
}
?>
