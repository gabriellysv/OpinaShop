<?php
session_start();
require 'conexao.php';

$empresa_id = $_SESSION['id_empresa'];
$nome = $_POST['nome'];
$descricao = $_POST['descricao'];
$foto = $_FILES['foto'];

$foto = base64_encode(file_get_contents($foto['tmp_name']));
$sql = "INSERT INTO produto (nome, descricao, foto, empresa_id) VALUES ('$nome', '$descricao', '$foto', '$empresa_id')";

if ($conexao->query($sql)) {
    $_SESSION['msg'] = "Produto cadastrado com sucesso!";
} else {
    $_SESSION['msg'] = "Erro: " . $conexao->error;
}

header("Location: ../pages/cadastroProduto.php");
exit;
?>