<?php
session_start();
require '../processos/conexao.php';

$email = $_POST['email'];
$senha = md5($_POST['senha']);

$sql = "SELECT * FROM admin WHERE email = '$email' AND senha = '$senha'";
$result = $conexao->query($sql);

if($result->num_rows > 0){
    $user = $result->fetch_assoc();
    $_SESSION['logado'] = true;
    $_SESSION['id_admin'] = $user['id_admin'];
    $_SESSION['nome'] = $user['nome'];
    $_SESSION['email'] = $user['email'];
    header("Location: ../paineis/painel_admin.php");
    exit;
}

$sql = "SELECT * FROM cliente WHERE email_cliente = '$email' AND senha = '$senha'";
$result = $conexao->query($sql);

if($result->num_rows > 0){
    $user = $result->fetch_assoc();
    $_SESSION['logado'] = true;
    $_SESSION['id_cliente'] = $user['id_cliente'];
    $_SESSION['nome'] = $user['nome'];
    $_SESSION['sobrenome'] = $user['sobrenome'];
    $_SESSION['email'] = $user['email_cliente'];
    $_SESSION['user'] = $user['user'];
    header("Location: ../paineis/painel_cliente.php");
    exit;
}

$sql = "SELECT * FROM empresa WHERE email = '$email' AND senha = '$senha'";
$result = $conexao->query($sql);

if($result->num_rows > 0){
    $user = $result->fetch_assoc();
    $_SESSION['logado'] = true;
    $_SESSION['id_empresa'] = $user['id_empresa'];
    $_SESSION['nome'] = $user['nome'];
    $_SESSION['email'] = $user['email'];
    header("Location: ../paineis/painel_empresa.php");
    exit;
}

$_SESSION['erro'] = "Email ou senha inválidos!";
header("Location: ../login.php");
exit;
?>