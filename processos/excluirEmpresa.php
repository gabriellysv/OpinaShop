<?php
session_start();
require 'conexao.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['msg'] = "ID da empresa não fornecido.";
    header("Location: ../pages/empresasAdmin.php");
    exit;
}

$id_empresa = intval($_GET['id']); // Converte para inteiro para evitar SQL injection

// Verifica se a empresa existe antes de deletar
$check = $conexao->query("SELECT id_empresa FROM empresa WHERE id_empresa = '$id_empresa'");
if ($check->num_rows == 0) {
    $_SESSION['msg'] = "Empresa não encontrada.";
    header("Location: ../pages/empresasAdmin.php");
    exit;
}

// Deleta avaliações relacionadas à empresa
$conexao->query("DELETE FROM avaliacao WHERE empresa_id = '$id_empresa'");

// Deleta produtos relacionados à empresa
$conexao->query("DELETE FROM produto WHERE empresa_id = '$id_empresa'");

// Por último, deleta a empresa
$sql = "DELETE FROM empresa WHERE id_empresa = '$id_empresa'";
if ($conexao->query($sql)) {
    $_SESSION['msg'] = "Empresa excluída com sucesso!";
} else {
    $_SESSION['msg'] = "Erro ao excluir a empresa: " . $conexao->error;
}

header("Location: ../pages/empresasAdmin.php");
exit;
?>
