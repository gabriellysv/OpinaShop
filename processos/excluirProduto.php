<?php
session_start();
require '../processos/conexao.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: ../pages/verProduto.php?status=erro");
    exit;
}

$id_empresa = $_SESSION['id_empresa'] ?? null;
$id_produto = intval($_GET['id']);

if (!$id_empresa) {
    header("Location: ../pages/login.php");
    exit;
}

// Verifica se o produto pertence à empresa
$check = $conexao->query("SELECT id_produto FROM produto WHERE id_produto = '$id_produto' AND empresa_id = '$id_empresa'");
if (!$check || $check->num_rows == 0) {
    header("Location: ../pages/verProduto.php?status=erro");
    exit;
}

// Marca o produto como indisponível em vez de deletar
$sql = "UPDATE produto SET status = 'indisponivel' WHERE id_produto = '$id_produto' AND empresa_id = '$id_empresa'";
if ($conexao->query($sql)) {
    header("Location: ../pages/verProduto.php?status=deletado");
} else {
    header("Location: ../pages/verProduto.php?status=erro");
}
exit;
?>