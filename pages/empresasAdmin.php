<?php
session_start();
require '../processos/conexao.php';

// BUSCAR TODAS AS EMPRESAS
$query = "SELECT id_empresa, nome, foto, email, classificacao FROM empresa ORDER BY id_empresa DESC";
$result = $conexao->query($query);

// Verificar erro da query
if (!$result) {
    die("Erro na consulta SQL: " . $conexao->error);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Empresas cadastradas</title>

<style>
body{
    background:#111;
    color:white;
    font-family:Arial, sans-serif;
    margin:0;
}
.container{
    padding:30px;
    margin-left:260px;
}
.grid{
    display:grid;
    grid-template-columns:repeat(auto-fill,minmax(300px,1fr));
    gap:20px;
}
.card{
    background:#1c1c1c;
    padding:15px;
    border-radius:12px;
    border:1px solid rgba(255,255,255,0.08);
}
.card img{
    width:100%;
    height:180px;
    object-fit:cover;
    border-radius:8px;
    background:#222;
}
.card-title{
    font-size:1.3em;
    font-weight:bold;
    margin-top:12px;
}
.card-email, .card-classificacao{
    color:#bbb;
}
.btn{
    display:inline-block;
    padding:8px 12px;
    border-radius:6px;
    text-decoration:none;
    font-weight:bold;
    color:white;
}
.btn-edit{ background:#6a3bbf; }
.btn-del{ background:#d9534f; }
</style>

</head>
<body>

<div class="container">
    <h1>🏢 Empresas Cadastradas</h1>
    <p>Gerencie todas as empresas do sistema</p>
    <a href="../paineis/painel_admin.php"></a>
    <?php if (!empty($_SESSION['msg'])): ?>
        <div style="background:#28a745; color:white; padding:12px 15px; border-radius:6px; margin-bottom:20px;">
            <?= htmlspecialchars($_SESSION['msg']) ?>
        </div>
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <div class="grid">
        
        <?php while ($e = $result->fetch_assoc()): ?>

        <div class="card">
            <?php if (!empty($e['foto'])): ?>
                <img src="<?= $e['foto'] ?>" alt="Foto da empresa">
            <?php else: ?>
                <div style="width:100%; height:180px; background:#222; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:60px;">🏢</div>
            <?php endif; ?>

            <div class="card-title"><?= htmlspecialchars($e['nome']) ?></div>
            <div class="card-email">📧 <?= htmlspecialchars($e['email']) ?></div>
            <div class="card-classificacao">⭐ <?= htmlspecialchars($e['classificacao']) ?></div>

            <br>

            
            <a class="btn btn-del" href="../processos/excluirEmpresa.php?id=<?= $e['id_empresa'] ?>" onclick="return confirm('Tem certeza que deseja excluir esta empresa?')">Excluir</a>
        </div>

        <?php endwhile; ?>
    </div>

</div>

</body>
</html>

<?php $conexao->close(); ?>
