<?php
session_start();
require 'conexao.php';

$id_cliente = $_SESSION['id_cliente'];
$id_avaliacao = $_GET['id'];


$sql = "DELETE FROM avaliacao WHERE id_avaliacao = '$id_avaliacao' AND cliente_id = '$id_cliente'";
$conexao->query($sql);

$_SESSION['msg'] = "Avaliação excluída com sucesso!";
header("Location: ../pages/verAvaliacoes.php");
exit;