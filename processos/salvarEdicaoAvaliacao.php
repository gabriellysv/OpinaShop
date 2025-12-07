<?php
session_start();
require 'conexao.php';

$id_cliente = $_SESSION['id_cliente'];
$id_avaliacao = intval($_POST['id_avaliacao']);
$titulo = $conexao->real_escape_string($_POST['titulo']);
$descricao = $conexao->real_escape_string($_POST['descricao']);
$nota = $conexao->real_escape_string($_POST['nota']);
$empresa_id = intval($_POST['empresa_id']);
$produto_id = intval($_POST['produto_id']);

$check = $conexao->query("SELECT imagem FROM avaliacao WHERE id_avaliacao = '$id_avaliacao' AND cliente_id = '$id_cliente'");

if (!$check || $check->num_rows == 0) {
    die("Você não pode editar esta avaliação.");
}

$avaliacao = $check->fetch_assoc();
$imagemAtual = $conexao->real_escape_string($avaliacao['imagem']);

$novaImagem = $imagemAtual;

if ($_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $tmp = $_FILES['imagem']['tmp_name'];
    $conteudo = file_get_contents($tmp);
    $novaImagem = $conexao->real_escape_string($conteudo);
}

$sql = "UPDATE avaliacao SET titulo = '$titulo', descricao = '$descricao', nota = '$nota', empresa_id = $empresa_id, produto_id = $produto_id, imagem = '$novaImagem' WHERE id_avaliacao = '$id_avaliacao' AND cliente_id = '$id_cliente'";

if ($conexao->query($sql)) {
    header("Location: ../pages/verAvaliacoes.php?msg=editado");
} else {
    echo "Erro ao editar: " . $conexao->error;
}

exit;
?>