<?php
session_start();
require '../processos/conexao.php';

$nome = $_POST['nome'];
$sobrenome = $_POST['sobrenome'];
$user = $_POST['user'];
$genero = $_POST['genero'];
$email = $_POST['email'];

$check = $conexao->query("SELECT id_cliente FROM cliente WHERE user = '$user' AND email <> '$email'");

if ($check->num_rows > 0) {
    header("Location: ../pages/editarPerfil.php?erro=Nome de usuário já está em uso");
    exit;
}

$sql = "UPDATE cliente SET nome = '$nome', sobrenome = '$sobrenome', user = '$user', genero = '$genero' WHERE email = '$email'";

if ($conexao->query($sql)) {
    header("Location: ../pages/perfilCliente.php");
} else {
    header("Location: ../pages/editarPerfil.php?erro=Erro ao atualizar");
}
exit;
?>