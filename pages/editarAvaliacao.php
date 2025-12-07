<?php
session_start();
require '../processos/conexao.php';

// Verifica login
if (!isset($_SESSION['id_cliente'])) {
    header("Location: /TCC/pages/login.php");
    exit;
}

$id_cliente = $_SESSION['id_cliente'];

// BUSCAR DADOS DO CLIENTE DO BANCO
$cliente_query = $conexao->query("SELECT nome, sobrenome, foto FROM cliente WHERE id_cliente = '$id_cliente'");
$cliente_data = $cliente_query->fetch_assoc();

$nome = $cliente_data['nome'] ?? 'Cliente';
$sobrenome = $cliente_data['sobrenome'] ?? '';
$foto_cliente = $cliente_data['foto'] ?? null;

// Obter ID da avaliação
$id_avaliacao = $_GET['id'] ?? null;

if (!$id_avaliacao) {
    header("Location: ../pages/verAvaliacoes.php");
    exit;
}

// Buscar avaliação específica do cliente
$avaliacao_query = $conexao->query("SELECT * FROM avaliacao WHERE id_avaliacao = '$id_avaliacao' AND cliente_id = '$id_cliente'");
$avaliacao = $avaliacao_query->fetch_assoc();

if (!$avaliacao) {
    header("Location: ../pages/verAvaliacoes.php");
    exit;
}

// Buscar empresas e produtos
$empresas = $conexao->query("SELECT id_empresa, nome FROM empresa ORDER BY nome");
$produtos = $conexao->query("SELECT id_produto, nome FROM produto WHERE empresa_id = '{$avaliacao['empresa_id']}' ORDER BY nome");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Avaliação - OpinaSHOP</title>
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
    --vermelho: #ff6b6b;
    --cinza-escuro: #2a2a2e;
}

/* SCROLLBAR PERSONALIZADA */
::-webkit-scrollbar {
    width: 12px;
    height: 12px;
}

::-webkit-scrollbar-track {
    background: var(--preto);
    border-left: 1px solid rgba(106, 59, 191, 0.1);
}

::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, var(--roxo), #8e5ce6);
    border-radius: 6px;
    border: 2px solid var(--preto);
}

/* Para Firefox */
* {
    scrollbar-width: thin;
    scrollbar-color: var(--roxo) var(--preto);
}

* { 
    box-sizing: border-box; 
    margin: 0; 
    padding: 0; 
}

body {
    background: var(--preto);
    font-family: "Poppins", sans-serif;
    min-height: 100vh;
    color: var(--branco);
}

/* Navbar */
.navbar {
    background: var(--preto);
    border-bottom: 1px solid rgba(106, 59, 191, 0.2);
    padding: 15px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
}

.site-logo {
    height: 45px;
    width: auto;
    object-fit: contain;
}

.cliente-profile {
    display: flex;
    align-items: center;
    gap: 15px;
    cursor: pointer;
    text-decoration: none;
}

.foto-cliente {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid var(--roxo);
}

.foto-cliente img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.foto-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, var(--roxo), #8e5ce6);
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--branco);
    font-weight: bold;
    font-size: 18px;
}

.cliente-info {
    text-align: right;
}

.cliente-nome {
    font-size: 16px;
    font-weight: 600;
    color: var(--branco);
    margin-bottom: 3px;
}

.cliente-status {
    font-size: 12px;
    color: var(--roxo);
    display: flex;
    align-items: center;
    gap: 5px;
}

.status-dot {
    width: 8px;
    height: 8px;
    background: var(--roxo);
    border-radius: 50%;
}

/* Conteúdo principal */
.main-content {
    padding: 40px;
    max-width: 1200px;
    margin: 0 auto;
}

/* Menu de navegação */
.dashboard-nav {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(106, 59, 191, 0.1);
}

.nav-tab {
    color: var(--texto-cinza);
    text-decoration: none;
    font-size: 16px;
    font-weight: 500;
    padding: 10px 20px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-tab.active {
    color: var(--roxo);
    background: rgba(106, 59, 191, 0.15);
}

/* Container do formulário */
.form-container {
    background: var(--cinza-card);
    border-radius: 12px;
    padding: 40px;
    border: 1px solid rgba(106, 59, 191, 0.1);
}

/* Títulos do formulário */
.form-title {
    font-size: 28px;
    font-weight: 700;
    color: var(--branco);
    margin-bottom: 10px;
    text-align: center;
}

.form-subtitle {
    color: var(--texto-cinza);
    text-align: center;
    margin-bottom: 40px;
    font-size: 16px;
}

/* Campos do formulário */
.form-group {
    margin-bottom: 25px;
}

.form-label {
    display: block;
    font-size: 16px;
    color: var(--branco);
    margin-bottom: 10px;
    font-weight: 500;
}

.form-input, .form-select, .form-textarea {
    width: 100%;
    background: rgba(255, 255, 255, 0.05);
    border: 2px solid rgba(106, 59, 191, 0.3);
    border-radius: 10px;
    padding: 14px 18px;
    color: var(--branco);
    font-size: 16px;
    font-family: "Poppins", sans-serif;
    transition: all 0.3s ease;
}

.form-input:focus, .form-select:focus, .form-textarea:focus {
    outline: none;
    border-color: var(--roxo);
    box-shadow: 0 0 0 3px rgba(106, 59, 191, 0.1);
}

.form-textarea {
    min-height: 120px;
    resize: vertical;
}

/* Campo de arquivo customizado */
.file-input-container {
    position: relative;
    width: 100%;
}

.file-input {
    opacity: 0;
    position: absolute;
    width: 100%;
    height: 100%;
    cursor: pointer;
    z-index: 2;
}

.file-input-label {
    background: rgba(255, 255, 255, 0.05);
    border: 2px dashed rgba(106, 59, 191, 0.3);
    border-radius: 10px;
    padding: 40px 20px;
    color: var(--texto-cinza);
    font-size: 16px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 15px;
    cursor: pointer;
    transition: all 0.3s ease;
}

.file-input-label:hover {
    border-color: var(--roxo);
    background: rgba(106, 59, 191, 0.05);
}

.file-input-label i {
    font-size: 32px;
    color: var(--roxo);
}

/* Imagem atual */
.imagem-atual-container {
    margin-top: 20px;
    text-align: center;
}

.imagem-atual-label {
    display: block;
    margin-bottom: 10px;
    color: var(--texto-cinza);
    font-weight: 500;
}

.imagem-atual {
    max-width: 300px;
    max-height: 200px;
    border-radius: 10px;
    border: 2px solid rgba(106, 59, 191, 0.3);
    margin-bottom: 20px;
}

/* Slider de nota */
.rating-container {
    background: rgba(255, 255, 255, 0.05);
    border: 2px solid rgba(106, 59, 191, 0.3);
    border-radius: 10px;
    padding: 20px;
}

.rating-slider {
    width: 100%;
    height: 8px;
    -webkit-appearance: none;
    appearance: none;
    background: linear-gradient(to right, var(--vermelho), var(--laranja), var(--verde));
    border-radius: 4px;
    outline: none;
    margin: 20px 0;
}

.rating-slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: var(--branco);
    border: 3px solid var(--roxo);
    cursor: pointer;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
}

.rating-slider::-moz-range-thumb {
    width: 24px;
    height: 24px;
    border-radius: 50%;
    background: var(--branco);
    border: 3px solid var(--roxo);
    cursor: pointer;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
}

.rating-display {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
}

.rating-value {
    font-size: 24px;
    font-weight: bold;
    color: var(--laranja);
}

.rating-stars {
    display: flex;
    gap: 5px;
}

.rating-stars i {
    font-size: 20px;
    color: var(--laranja);
}

/* Botões */
.button-group {
    display: flex;
    gap: 15px;
    margin-top: 40px;
}

.btn {
    flex: 1;
    padding: 16px 24px;
    font-size: 16px;
    font-weight: 600;
    border-radius: 10px;
    cursor: pointer;
    text-decoration: none;
    text-align: center;
    border: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn-primary {
    background: var(--roxo);
    color: var(--branco);
}

.btn-primary:hover {
    background: #5a2fa8;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(106, 59, 191, 0.3);
}

.btn-secondary {
    background: transparent;
    color: var(--texto-cinza);
    border: 2px solid rgba(106, 59, 191, 0.3);
}

.btn-secondary:hover {
    border-color: var(--roxo);
    color: var(--branco);
    transform: translateY(-2px);
}

/* Layout do formulário */
.form-horizontal {
    display: flex;
    gap: 30px;
    margin-bottom: 30px;
}

.form-left, .form-right {
    flex: 1;
}

/* Mensagens */
.msg {
    background: rgba(255, 107, 107, 0.1);
    border: 1px solid rgba(255, 107, 107, 0.3);
    color: var(--vermelho);
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 30px;
    text-align: center;
}

.success-msg {
    background: rgba(126, 217, 87, 0.1);
    border: 1px solid rgba(126, 217, 87, 0.3);
    color: var(--verde);
}

/* Responsividade */
@media (max-width: 768px) {
    .navbar {
        padding: 15px 20px;
    }
    
    .site-logo {
        height: 40px;
    }
    
    .foto-cliente {
        width: 40px;
        height: 40px;
    }
    
    .main-content {
        padding: 25px 20px;
    }
    
    .form-container {
        padding: 25px;
    }
    
    .dashboard-nav {
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .form-horizontal {
        flex-direction: column;
        gap: 20px;
    }
    
    .button-group {
        flex-direction: column;
    }
}

@media (max-width: 480px) {
    .navbar {
        flex-direction: column;
        gap: 15px;
        padding: 15px;
    }
    
    .cliente-info {
        text-align: center;
    }
    
    .dashboard-nav {
        flex-direction: column;
        align-items: center;
    }
    
    .nav-tab {
        width: 100%;
        justify-content: center;
    }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <!-- Logo do Site -->
    <img src="../img/logo.png" alt="Logo do Site" class="site-logo">
    
    <!-- Perfil do Cliente -->
    <a href="../pages/perfilCliente.php" class="cliente-profile">
        <div class="foto-cliente">
            <?php if (!empty($foto_cliente)): ?>
                <img src="data:image/jpeg;base64,<?= base64_encode($foto_cliente) ?>" alt="Foto do Cliente">
            <?php else: ?>
                <div class="foto-placeholder">
                    <?= strtoupper(substr($nome, 0, 1)) ?>
                </div>
            <?php endif; ?>
        </div>
        <div class="cliente-info">
            <div class="cliente-nome"><?= htmlspecialchars($nome . ' ' . $sobrenome) ?></div>
            <div class="cliente-status">
                <span class="status-dot"></span>
                Editar Avaliação
            </div>
        </div>
    </a>
</nav>

<!-- Conteúdo Principal -->
<div class="main-content">
    <!-- Menu de navegação -->
    <div class="dashboard-nav">
        <a href="../paineis/painel_cliente.php" class="nav-tab">
            <i class="fas fa-home"></i> Início
        </a>
        <a href="../pages/avaliar.php" class="nav-tab">
            <i class="fas fa-star"></i> Nova Avaliação
        </a>
        <a href="../pages/verAvaliacoes.php" class="nav-tab active">
            <i class="fas fa-list"></i> Minhas Avaliações
        </a>
        <a href="../pages/perfilCliente.php" class="nav-tab">
            <i class="fas fa-user"></i> Perfil
        </a>
        <a href="../logout.php" class="nav-tab" style="color: var(--vermelho);">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </div>

    <!-- Container do formulário -->
    <div class="form-container">
        <?php if(isset($_SESSION['msg'])): ?>
            <div class="msg">
                <?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
            </div>
        <?php endif; ?>

        <!-- Conteúdo do formulário -->
        <div class="form-content">
            <h1 class="form-title">✏ Editar Avaliação</h1>
            <p class="form-subtitle">Atualize os dados da sua avaliação</p>

            <form method="POST" action="../processos/salvarEdicaoAvaliacao.php" enctype="multipart/form-data" id="formAvaliacao">
                <input type="hidden" name="id_avaliacao" value="<?= $avaliacao['id_avaliacao'] ?>">

                <div class="form-horizontal">
                    <div class="form-left">
                        <div class="form-group">
                            <label class="form-label">Empresa:</label>
                            <select name="empresa_id" class="form-select" required id="empresaSelect">
                                <option value="">Selecione uma empresa</option>
                                <?php 
                                $empresas->data_seek(0); // Resetar o ponteiro do resultado
                                while ($e = $empresas->fetch_assoc()): 
                                ?>
                                    <option value="<?= $e['id_empresa'] ?>" <?= ($avaliacao['empresa_id'] == $e['id_empresa']) ? 'selected' : '' ?>>
                                        <?= $e['nome'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Produto:</label>
                            <select name="produto_id" class="form-select" required id="produtoSelect">
                                <option value="">Selecione um produto</option>
                                <?php while ($p = $produtos->fetch_assoc()): ?>
                                    <option value="<?= $p['id_produto'] ?>" <?= ($avaliacao['produto_id'] == $p['id_produto']) ? 'selected' : '' ?>>
                                        <?= $p['nome'] ?>
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Título da avaliação:</label>
                            <input type="text" name="titulo" class="form-input" value="<?= htmlspecialchars($avaliacao['titulo']) ?>" placeholder="Ex: Excelente produto!" required>
                        </div>
                    </div>

                    <div class="form-right">
                        <div class="form-group">
                            <label class="form-label">Descrição detalhada:</label>
                            <textarea name="descricao" class="form-textarea" placeholder="Descreva sua experiência com o produto..." required><?= htmlspecialchars($avaliacao['descricao']) ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Nota:</label>
                            <div class="rating-container">
                                <input type="range" class="rating-slider" id="notaSlider" name="nota" 
                                       min="0" max="5" step="0.5" value="<?= $avaliacao['nota'] ?>">
                                <div class="rating-display">
                                    <div class="rating-value" id="notaValue"><?= $avaliacao['nota'] ?></div>
                                    <div class="rating-stars" id="notaStars">
                                        <!-- As estrelas serão geradas por JavaScript -->
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Imagem atual:</label>
                            <?php if (!empty($avaliacao['imagem'])): ?>
                                <div class="imagem-atual-container">
                                    <img class="imagem-atual" src="data:image/jpeg;base64,<?= base64_encode($avaliacao['imagem']) ?>" alt="Imagem atual">
                                    <div class="form-check" style="margin-top: 10px;">
                                        <label style="display: flex; align-items: center; gap: 8px; color: var(--texto-cinza); cursor: pointer;">
                                            <input type="checkbox" name="remover_imagem" value="1" style="width: 16px; height: 16px;">
                                            Remover imagem atual
                                        </label>
                                    </div>
                                </div>
                            <?php else: ?>
                                <p style="color: var(--texto-cinza); font-style: italic; text-align: center; padding: 20px; border: 2px dashed rgba(106, 59, 191, 0.3); border-radius: 10px;">
                                    Nenhuma imagem enviada
                                </p>
                            <?php endif; ?>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Alterar imagem (opcional):</label>
                            <div class="file-input-container">
                                <input type="file" name="imagem" class="file-input" accept="image/*" id="fileInput">
                                <label for="fileInput" class="file-input-label">
                                    <i class="fas fa-cloud-upload-alt"></i>
                                    <span id="fileName">Clique para selecionar uma nova imagem</span>
                                    <small>Formatos suportados: JPG, PNG (Max: 5MB)</small>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="button-group">
                    <a href="../pages/verAvaliacoes.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Salvar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Função para atualizar o display da nota
function atualizarNotaDisplay() {
    const slider = document.getElementById('notaSlider');
    const valueDisplay = document.getElementById('notaValue');
    const starsDisplay = document.getElementById('notaStars');
    const nota = parseFloat(slider.value);
    
    // Atualizar valor numérico
    valueDisplay.textContent = nota.toFixed(1);
    
    // Atualizar estrelas
    let starsHTML = '';
    for (let i = 1; i <= 5; i++) {
        if (i <= nota) {
            // Estrela cheia
            starsHTML += '<i class="fas fa-star"></i>';
        } else if (i - 0.5 <= nota) {
            // Meia estrela
            starsHTML += '<i class="fas fa-star-half-alt"></i>';
        } else {
            // Estrela vazia
            starsHTML += '<i class="far fa-star"></i>';
        }
    }
    starsDisplay.innerHTML = starsHTML;
}

// Função para mostrar nome do arquivo selecionado
document.getElementById('fileInput').addEventListener('change', function(e) {
    const fileName = document.getElementById('fileName');
    if (this.files && this.files[0]) {
        fileName.textContent = this.files[0].name;
    } else {
        fileName.textContent = 'Clique para selecionar uma nova imagem';
    }
});

// Função para carregar produtos da empresa selecionada
document.getElementById('empresaSelect').addEventListener('change', function() {
    const empresaId = this.value;
    const produtoSelect = document.getElementById('produtoSelect');
    
    if (!empresaId) {
        produtoSelect.innerHTML = '<option value="">Selecione um produto</option>';
        return;
    }
    
    // Fazer requisição AJAX para buscar produtos da empresa
    fetch(`../processos/getProdutosByEmpresa.php?empresa_id=${empresaId}`)
        .then(response => response.json())
        .then(data => {
            let options = '<option value="">Selecione um produto</option>';
            data.forEach(produto => {
                options += `<option value="${produto.id_produto}">${produto.nome}</option>`;
            });
            produtoSelect.innerHTML = options;
        })
        .catch(error => {
            console.error('Erro ao carregar produtos:', error);
        });
});

// Inicializar o display da nota
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar slider de nota
    const notaSlider = document.getElementById('notaSlider');
    if (notaSlider) {
        notaSlider.addEventListener('input', atualizarNotaDisplay);
        atualizarNotaDisplay();
    }
    
    // Validação do formulário
    const formAvaliacao = document.getElementById('formAvaliacao');
    if (formAvaliacao) {
        formAvaliacao.addEventListener('submit', function(e) {
            // Validação da nota
            const nota = parseFloat(notaSlider.value);
            if (nota < 0 || nota > 5) {
                e.preventDefault();
                alert('Por favor, selecione uma nota entre 0 e 5');
                return false;
            }
            
            // Validação do arquivo (tamanho máximo 5MB)
            const fileInput = document.getElementById('fileInput');
            if (fileInput.files[0]) {
                const fileSize = fileInput.files[0].size / 1024 / 1024; // em MB
                if (fileSize > 5) {
                    e.preventDefault();
                    alert('A imagem deve ter no máximo 5MB');
                    return false;
                }
            }
            
            // Validação da empresa e produto
            const empresaSelect = document.getElementById('empresaSelect');
            const produtoSelect = document.getElementById('produtoSelect');
            
            if (!empresaSelect.value) {
                e.preventDefault();
                alert('Por favor, selecione uma empresa');
                return false;
            }
            
            if (!produtoSelect.value) {
                e.preventDefault();
                alert('Por favor, selecione um produto');
                return false;
            }
            
            return true;
        });
    }
});
</script>

</body>
</html>