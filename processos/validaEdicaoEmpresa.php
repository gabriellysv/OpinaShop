<?php
// Validação simples
$erro = '';

if (empty($nome) || empty($email)) {
    $erro = "Nome e email são obrigatórios.";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erro = "Formato de email inválido.";
} else {
    // Verifica se o email já existe em outra empresa
    $check = $conexao->query("SELECT id_empresa FROM empresa WHERE email='$email' AND id_empresa != '$id_empresa'");
    if ($check->num_rows > 0) {
        $erro = "Este email já está em uso por outra empresa.";
    }
}
?>
