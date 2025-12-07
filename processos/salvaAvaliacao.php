<?php
session_start();
require 'conexao.php';

if ($_POST) {

    $empresa_id = intval($_POST['empresa_id']);
    $produto_id = intval($_POST['produto_id']);
    $titulo = $conexao->real_escape_string($_POST['titulo']);
    $descricao = $conexao->real_escape_string($_POST['descricao']);
    $nota = $conexao->real_escape_string($_POST['nota']);
    $cliente_id = $_SESSION['id_cliente'];

    // FOTO EM LONGBLOB
    $foto = NULL;

    if (!empty($_FILES['foto']['tmp_name'])) {
        $foto = $conexao->real_escape_string(file_get_contents($_FILES['foto']['tmp_name']));
    }

    $sql = "INSERT INTO avaliacao 
            (cliente_id, empresa_id, produto_id, titulo, descricao, nota, imagem)
            VALUES 
            ('$cliente_id', $empresa_id, $produto_id, '$titulo', '$descricao', '$nota', '$foto')";

    if ($conexao->query($sql)) {
        $_SESSION['msg'] = "Avaliação cadastrada!";
    } else {
        $_SESSION['msg'] = "Erro ao salvar: " . $conexao->error;
    }

    header("Location: ../pages/avaliar.php");
    exit;

} else {
    $_SESSION['msg'] = "Nenhum dado enviado.";
    header("Location: ../pages/avaliar.php");
    exit;
}
?>
