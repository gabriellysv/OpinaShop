<?php
session_start();
require '../processos/conexao.php';

$nome = $_POST['nome'];
$email = $_POST['email'];
$senha = $_POST['senha'];
$classificacao = $_POST['classificacao'];

if (strlen($senha) < 6) {
    $_SESSION['msg'] = "Erro: a senha deve ter no mínimo 6 caracteres!";
    $_SESSION['form_data'] = $_POST; // Mantém dados do formulário
    header("Location: ../pages/cadastroEmpresa.php");
    exit;
}

$check = $conexao->query("SELECT id_empresa FROM empresa WHERE email = '$email'");

if ($check->num_rows > 0) {
    $_SESSION['msg'] = "Erro: este email já está sendo usado!";
    $_SESSION['form_data'] = $_POST; // Mantém dados do formulário
    header("Location: ../pages/cadastroEmpresa.php");
    exit;
}

$senha_hash = md5($senha);
$sql = "INSERT INTO empresa (nome, email, senha, classificacao) VALUES ('$nome', '$email', '$senha_hash', '$classificacao')";

if ($conexao->query($sql)) {
    $_SESSION['id_empresa'] = $conexao->insert_id;
    $_SESSION['msg'] = "Empresa cadastrada com sucesso!";
    unset($_SESSION['form_data']); // Remove dados ao sucesso
} else {
    $_SESSION['msg'] = "Erro ao cadastrar empresa!";
}

header("Location: ../pages/cadastroEmpresa.php");
exit;
?>