<?php 
session_start();
require '../processos/conexao.php';

if (!isset($_SESSION['id_empresa'])) {
    header("Location: ../login.php");
    exit;
}

// Buscar dados da empresa para a navbar
$id_empresa = $_SESSION['id_empresa'];
$nome_empresa = $_SESSION['nome'] ?? 'Empresa';

// Buscar foto da empresa
$empresa_query = $conexao->query("SELECT foto FROM empresa WHERE id_empresa = '$id_empresa'");
$empresa_data = $empresa_query->fetch_assoc();
$foto_empresa = $empresa_data['foto'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cadastrar Produto - <?= htmlspecialchars($nome_empresa) ?></title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --verde: #7ed957;
    --laranja: #ffbd59;
    --roxo: #6a3bbf;
    --preto: #0f0f11;
    --cinza-card: #1b1b1f;
    --branco: #ffffff;
    --texto-cinza: #cecece;
}

* { margin: 0; padding: 0; box-sizing: border-box; }

body {
    background: var(--preto);
    font-family: "Poppins", sans-serif;
    color: var(--branco);
}

/* Scrollbar */
::-webkit-scrollbar { width: 10px; }
::-webkit-scrollbar-track { background: var(--preto); }
::-webkit-scrollbar-thumb { background: var(--verde); border-radius: 5px; }
::-webkit-scrollbar-thumb:hover { background: var(--laranja); }

/* NAVBAR EXATAMENTE IGUAL AO PAINEL */
.navbar {
    background: var(--preto);
    border-bottom: 1px solid rgba(126, 217, 87, 0.2);
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
}

.site-logo { height: 45px; width: auto; object-fit: contain; }

.empresa-profile {
    display: flex;
    align-items: center;
    gap: 15px;
    text-decoration: none;
}

.foto-empresa {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid var(--verde);
}

.foto-empresa img { width: 100%; height: 100%; object-fit: cover; }

.foto-placeholder {
    width: 100%; height: 100%;
    background: linear-gradient(135deg, var(--verde), var(--laranja));
    display: flex; align-items: center; justify-content: center;
    color: var(--preto); font-weight: bold; font-size: 18px;
}

.empresa-nome { font-size: 16px; font-weight: 600; color: var(--branco); }

/* Menu de navegação */
.dashboard-nav {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin: 30px auto 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(126, 217, 87, 0.1);
    max-width: 1400px;
}

.nav-tab {
    color: var(--texto-cinza);
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.3s ease;
}

.nav-tab:hover { color: var(--branco); background: rgba(126, 217, 87, 0.1); }
.nav-tab.active { color: var(--verde); background: rgba(126, 217, 87, 0.15); }

/* Conteúdo Principal */
.main-content { 
    padding: 40px; 
    max-width: 1400px;
    margin: 0 auto;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 200px);
}

/* Card do Formulário */
.form-container {
    background: var(--cinza-card);
    padding: 50px;
    border-radius: 20px;
    width: 100%;
    max-width: 800px;
    border: 1px solid rgba(126, 217, 87, 0.1);
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
}

.form-header {
    margin-bottom: 40px;
    text-align: center;
}

.form-header h1 {
    font-size: 2.2em;
    color: var(--branco);
    margin-bottom: 10px;
}

.form-header p {
    color: var(--texto-cinza);
    font-size: 1.1em;
}

/* Layout Horizontal do Formulário */
.form-horizontal {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 30px;
    margin-bottom: 30px;
}

.form-group {
    margin-bottom: 0;
}

.form-group.full-width {
    grid-column: 1 / -1;
}

.form-group label {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 12px;
    color: var(--branco);
    font-weight: 600;
    font-size: 1em;
}

.form-group label i {
    color: var(--verde);
    font-size: 1.1em;
}

.form-control {
    width: 100%;
    padding: 15px 20px;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(126, 217, 87, 0.3);
    border-radius: 10px;
    color: var(--branco);
    font-size: 16px;
    transition: all 0.3s ease;
}

.form-control:focus {
    outline: none;
    border-color: var(--verde);
    box-shadow: 0 0 0 3px rgba(126, 217, 87, 0.1);
}

textarea.form-control {
    min-height: 150px;
    resize: vertical;
}

/* File Input */
.file-input-wrapper {
    position: relative;
    width: 100%;
    height: 100%;
}

.file-input-wrapper input[type="file"] {
    position: absolute;
    left: 0;
    top: 0;
    opacity: 0;
    width: 100%;
    height: 100%;
    cursor: pointer;
}

.file-input-label {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 15px;
    padding: 40px 20px;
    background: rgba(255, 255, 255, 0.05);
    border: 2px dashed rgba(126, 217, 87, 0.3);
    border-radius: 10px;
    color: var(--texto-cinza);
    cursor: pointer;
    transition: all 0.3s ease;
    height: 100%;
    text-align: center;
}

.file-input-label:hover {
    background: rgba(126, 217, 87, 0.1);
    border-color: var(--verde);
}

.file-input-label i {
    color: var(--verde);
    font-size: 2.5em;
}

.file-input-label span {
    font-size: 1.1em;
}

.file-input-label small {
    font-size: 0.9em;
    color: var(--texto-cinza);
}

/* Botões */
.button-group {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-top: 40px;
}

.btn {
    padding: 16px 20px;
    border: none;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    text-decoration: none;
}

.btn-primary {
    background: linear-gradient(90deg, var(--verde), #6bc346);
    color: var(--preto);
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(126, 217, 87, 0.4);
}

.btn-secondary {
    background: rgba(255, 255, 255, 0.1);
    color: var(--branco);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.btn-secondary:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: translateY(-2px);
}

/* Mensagens */
.alert {
    padding: 15px 20px;
    border-radius: 10px;
    margin-bottom: 30px;
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 1em;
}

.alert-success {
    background: rgba(126, 217, 87, 0.1);
    border: 1px solid var(--verde);
    color: var(--verde);
}

.alert-error {
    background: rgba(255, 107, 107, 0.1);
    border: 1px solid #ff6b6b;
    color: #ff6b6b;
}

/* Preview da Imagem */
.preview-container {
    width: 100%;
    height: 200px;
    margin-top: 15px;
    border: 1px solid rgba(126, 217, 87, 0.3);
    border-radius: 10px;
    overflow: hidden;
    background: rgba(255, 255, 255, 0.05);
    display: none;
}

.preview-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Responsivo */
@media (max-width: 768px) {
    .main-content { padding: 20px; }
    .form-container { padding: 30px; }
    .navbar { padding: 15px 20px; }
    .form-horizontal { grid-template-columns: 1fr; gap: 20px; }
    .button-group { grid-template-columns: 1fr; }
    .dashboard-nav { flex-wrap: wrap; }
}
</style>
</head>

<body>

<!-- NAVBAR EXATAMENTE IGUAL AO PAINEL -->
<nav class="navbar">
    <img src="../img/logo.png" alt="Logo" class="site-logo">
    <a href="../paineis/painel_empresa.php" class="empresa-profile">
        <div class="foto-empresa">
            <?php if (!empty($foto_empresa)): ?>
                <img src="<?= htmlspecialchars($foto_empresa) ?>" alt="Foto">
            <?php else: ?>
                <div class="foto-placeholder"><?= strtoupper(substr($nome_empresa, 0, 1)) ?></div>
            <?php endif; ?>
        </div>
        <div class="empresa-nome"><?= htmlspecialchars($nome_empresa) ?></div>
    </a>
</nav>

<!-- Menu de navegação -->
<div class="dashboard-nav">
    <a href="../paineis/painel_empresa.php" class="nav-tab">
        <i class="fas fa-chart-line"></i> Dashboard
    </a>
    <a href="#" class="nav-tab active">
        <i class="fas fa-plus-circle"></i> Cadastrar Produto
    </a>
    <a href="../pages/verProduto.php" class="nav-tab">
        <i class="fas fa-box"></i> Meus Produtos
    </a>
    <a href="../logout.php" class="nav-tab" style="color: #ff6b6b;">
        <i class="fas fa-sign-out-alt"></i> Sair
    </a>
</div>

<div class="main-content">
    <div class="form-container">
        <div class="form-header">
            <h1>Cadastrar Novo Produto</h1>
            <p>Preencha as informações do seu produto para começar a receber avaliações</p>
        </div>

        <?php if (isset($_SESSION['msg'])): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <?= $_SESSION['msg']; ?>
                <?php unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <?= $_SESSION['error']; ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="../processos/validaProduto.php" method="post" enctype="multipart/form-data">
            <!-- Primeira linha: Nome e Foto lado a lado -->
            <div class="form-horizontal">
                <div class="form-group">
                    <label for="nome"><i class="fas fa-tag"></i> Nome do Produto</label>
                    <input type="text" id="nome" name="nome" class="form-control" 
                           placeholder="Digite o nome do produto" required>
                </div>

                <div class="form-group">
                    <label for="foto"><i class="fas fa-camera"></i> Foto do Produto</label>
                    <div class="file-input-wrapper">
                        <input type="file" id="foto" name="foto" accept="image/*" required>
                        <label for="foto" class="file-input-label">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <span id="file-name">Escolher arquivo</span>
                            <small>Clique ou arraste uma imagem</small>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Segunda linha: Descrição ocupa toda a largura -->
            <div class="form-group full-width">
                <label for="descricao"><i class="fas fa-align-left"></i> Descrição</label>
                <textarea id="descricao" name="descricao" class="form-control" 
                          placeholder="Descreva detalhadamente o seu produto..." required></textarea>
            </div>

            <!-- Preview da imagem -->
            <div class="form-group full-width">
                <div class="preview-container" id="preview-container">
                    <img id="preview-image" src="" alt="Pré-visualização">
                </div>
            </div>

            <!-- Botões -->
            <div class="button-group">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus-circle"></i> Cadastrar Produto
                </button>
                <a href="../paineis/painel_empresa.php" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar ao Dashboard
                </a>
            </div>
        </form>
    </div>
</div>

<script>
// Atualizar nome do arquivo e mostrar preview
document.getElementById('foto').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const fileName = file ? file.name : 'Escolher arquivo';
    document.getElementById('file-name').textContent = fileName;
    
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
            document.getElementById('preview-container').style.display = 'block';
        }
        reader.readAsDataURL(file);
    } else {
        document.getElementById('preview-container').style.display = 'none';
    }
});

// Validação do formulário
document.querySelector('form').addEventListener('submit', function(e) {
    const nome = document.getElementById('nome').value.trim();
    const descricao = document.getElementById('descricao').value.trim();
    const foto = document.getElementById('foto').files[0];
    
    if (nome.length < 3) {
        e.preventDefault();
        alert('O nome do produto deve ter pelo menos 3 caracteres.');
        return;
    }
    
    if (descricao.length < 10) {
        e.preventDefault();
        alert('A descrição deve ter pelo menos 10 caracteres.');
        return;
    }
    
    if (!foto) {
        e.preventDefault();
        alert('Por favor, selecione uma imagem para o produto.');
        return;
    }
});
</script>

</body>
</html>