<?php
session_start();
require '../processos/conexao.php';

if ($_POST['etapa'] == "1") {
    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $confirmar = $_POST['confirmarSenha'];

    if (strlen($senha) < 6) {
        $_SESSION['erro'] = "A senha deve ter no mínimo 6 caracteres!";
        $_SESSION['form_data'] = $_POST; // Mantém dados do formulário
        header("Location: ../pages/cadastroCliente.php");
        exit;
    }

    if ($senha !== $confirmar) {
        $_SESSION['erro'] = "As senhas não coincidem!";
        $_SESSION['form_data'] = $_POST; // Mantém dados do formulário
        header("Location: ../pages/cadastroCliente.php");
        exit;
    }

    $check = $conexao->query("SELECT id_cliente FROM cliente WHERE email_cliente = '$email'");
    if ($check->num_rows > 0) {
        $_SESSION['erro'] = "Este email já está cadastrado!";
        header("Location: ../pages/cadastroCliente.php");
        exit;
    }

    $_SESSION['dados'] = [
        'nome' => $nome,
        'sobrenome' => $sobrenome,
        'email' => $email,
        'senha' => md5($senha) 
    ];

    $_SESSION['etapa2'] = true;
    header("Location: ../pages/cadastroCliente.php");
    exit;
}
if ($_POST['etapa'] == "2") {
    $user = $_POST['user'];

    $check = $conexao->query("SELECT id_cliente FROM cliente WHERE user = '$user'");
    if ($check->num_rows > 0) {
        $_SESSION['erro'] = "Este nome de usuário já existe!";
        $_SESSION['etapa2'] = true;
        header("Location: ../pages/cadastroCliente.php");
        exit;
    }

    $d = $_SESSION['dados'];
    $sql = "INSERT INTO cliente (nome, sobrenome, email_cliente, user, senha) VALUES ('{$d['nome']}', '{$d['sobrenome']}', '{$d['email']}', '$user', '{$d['senha']}')";

    if ($conexao->query($sql)) {
        // Limpar session após cadastro bem-sucedido
        unset($_SESSION['etapa2']);
        unset($_SESSION['dados']);
        unset($_SESSION['form_data']);
        header("Location: ../login.php");
    } else {
        echo "Erro ao cadastrar: " . $conexao->error;
    }
}
exit;
?>