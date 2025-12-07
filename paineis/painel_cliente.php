<?php
session_start();
require '../processos/conexao.php';

// Verifica login
if (!isset($_SESSION['id_cliente'])) {
    header("Location: /TCC/pages/login.php");
    exit;
}

$id_cliente = $_SESSION['id_cliente'];

// BUSCAR DADOS DO CLIENTE DO BANCO - CORRIGIDO
$cliente_query = $conexao->query("SELECT nome, sobrenome, foto FROM cliente WHERE id_cliente = '$id_cliente'");
$cliente_data = $cliente_query->fetch_assoc();

$nome = $cliente_data['nome'] ?? 'Cliente';
$sobrenome = $cliente_data['sobrenome'] ?? '';
$foto_cliente = $cliente_data['foto'] ?? null;

$filtro = $_GET['filtro'] ?? 'tudo';

// Construir a condição WHERE
$whereClause = "WHERE 1=1";
if ($filtro !== 'tudo') {
    $filtro_escape = $conexao->real_escape_string($filtro);
    $whereClause .= " AND e.classificacao = '$filtro_escape'";
}

// Consulta corrigida com COALESCE para produtos excluídos
$sql_feed = "
    SELECT 
        a.id_avaliacao, 
        a.titulo, 
        a.descricao, 
        a.nota,
        c.user AS user_cliente, 
        c.id_cliente AS cliente_id,
        COALESCE(p.nome, 'Produto Indisponível') AS produto_nome,
        COALESCE(e.nome, 'Empresa Não Encontrada') AS empresa_nome,
        e.classificacao,
        a.imagem,
        CASE 
            WHEN p.id_produto IS NULL THEN 'indisponivel'
            ELSE 'disponivel'
        END AS disponibilidade
    FROM avaliacao a
    LEFT JOIN cliente c ON a.cliente_id = c.id_cliente
    LEFT JOIN produto p ON a.produto_id = p.id_produto
    LEFT JOIN empresa e ON a.empresa_id = e.id_empresa
    $whereClause
    ORDER BY a.id_avaliacao DESC
    LIMIT 50
";

$result_feed = $conexao->query($sql_feed);

if (!$result_feed) {
    echo "<!-- Erro SQL: " . htmlspecialchars($conexao->error) . " -->";
    die("Erro na consulta: " . $conexao->error);
}

// FUNÇÃO GERAR ESTRELAS - IGUAL AO PAINEL DA EMPRESA
function gerarEstrelas($nota) {
    $nota = floatval($nota); // Garante que é número
    $html = '';
    
    // Estrelas cheias
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $nota) {
            // Estrela cheia
            $html .= '<i class="fas fa-star" style="color: #ffbd59;"></i>';
        } elseif ($i - 0.5 <= $nota) {
            // Meia estrela
            $html .= '<i class="fas fa-star-half-alt" style="color: #ffbd59;"></i>';
        } else {
            // Estrela vazia
            $html .= '<i class="far fa-star" style="color: #ffbd59; opacity: 0.5;"></i>';
        }
    }
    
    return $html;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Painel do Cliente</title>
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
    max-width: 1400px;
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

/* Banner - MANTIDO COMO NO ORIGINAL */
.banner {
    width: 100%;
    height: 230px;
    border-radius: 18px;
    background: url('../img/banner-cliente.png') center/cover no-repeat;
    margin-bottom: 35px;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-start;
    padding-left: 40px;
    padding-top: 10px;
}

.banner-text { 
    z-index: 2; 
    max-width: 420px; 
    margin-bottom: 90px; 
}

.banner-text h2 { 
    font-size: 2.2em; 
    font-weight: 700; 
    color: var(--branco);
}

.banner-text p { 
    font-size: 1.2em; 
    color: var(--texto-cinza);
}

.banner-button { 
    position: absolute; 
    bottom: 20px; 
    left: 40px; 
}

.banner-button a {
    display: inline-block;
    padding: 12px 26px;
    font-size: 17px;
    font-weight: 600;
    border-radius: 14px;
    text-decoration: none;
    color: var(--branco);
    background: var(--cinza-escuro);
}

/* Filtro */
.filter-section { 
    margin-bottom: 40px; 
}

.filter-section label { 
    display: block; 
    font-size: 17px; 
    margin-bottom: 10px; 
    font-weight: 500; 
    color: var(--branco);
}

.filter-select {
    padding: 14px 18px;
    width: 270px;
    font-size: 15px;
    background: var(--cinza-card);
    color: var(--branco);
    border: 2px solid var(--roxo);
    border-radius: 12px;
    cursor: pointer;
    appearance: none;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' fill='white' viewBox='0 0 24 24'%3e%3cpath d='M7 10l5 5 5-5z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right 15px center;
    background-size: 16px;
}

.filter-select:focus {
    outline: none;
    border-color: var(--laranja);
}

/* Avaliações */
.avaliacoes-section {
    margin-bottom: 60px;
}

.section-title {
    font-size: 1.5em;
    font-weight: 600;
    margin-bottom: 30px;
    color: var(--branco);
    text-align: center;
}

.avaliacoes-grid {
    display: flex;
    flex-direction: column;
    gap: 25px;
}

.avaliacao-card {
    background: var(--cinza-card);
    border-radius: 12px;
    padding: 30px;
    border: 1px solid rgba(106, 59, 191, 0.1);
    position: relative;
    overflow: hidden;
}

.avaliacao-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(106, 59, 191, 0.1);
}

.produto-info h3 {
    font-size: 1.3em;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--branco);
    display: flex;
    align-items: center;
    gap: 10px;
}

.produto-indisponivel {
    color: var(--vermelho);
    display: flex;
    align-items: center;
    gap: 8px;
}

.empresa-info {
    color: var(--texto-cinza);
    font-size: 1em;
    display: flex;
    align-items: center;
    gap: 8px;
}

.classificacao-badge {
    background: rgba(106, 59, 191, 0.2);
    color: var(--roxo);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.9em;
    font-weight: 500;
    border: 1px solid rgba(106, 59, 191, 0.3);
}

.cliente-info-small {
    color: var(--texto-cinza);
    font-size: 0.95em;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-top: 5px;
}

/* BADGE COM ESTRELAS - IGUAL AO PAINEL DA EMPRESA */
.badge-estrelas {
    display: flex;
    align-items: center;
    gap: 6px;
    background: var(--laranja);
    padding: 10px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 1em;
}

/* ESTRELAS - ESTILO DIRETO IGUAL AO PAINEL DA EMPRESA */
.badge-estrelas i { 
    font-size: 1em; 
    color: var(--preto) !important; /* FORÇA cor preta */
}

/* Container da nota */
.nota-container {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avaliacao-titulo {
    font-size: 1.2em;
    font-weight: 500;
    margin-bottom: 20px;
    color: var(--branco);
    font-style: italic;
}

/* Sistema de expansão COM CSS PURO */
.details-toggle {
    display: none;
}

.details-content {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.5s ease;
    margin-top: 0;
}

.details-toggle:checked ~ .details-content {
    max-height: 1000px; /* Valor alto o suficiente para conter o conteúdo */
    margin-top: 20px;
}

.details-toggle:checked ~ .details-label .expand-icon {
    transform: rotate(180deg);
}

.details-label {
    cursor: pointer;
    display: block;
}

.expand-icon {
    position: absolute;
    right: 20px;
    top: 20px;
    color: var(--roxo);
    transition: transform 0.3s;
    font-size: 0.9em;
}

.avaliacao-descricao {
    color: var(--texto-cinza);
    line-height: 1.6;
    margin-bottom: 25px;
    font-size: 1em;
}

.avaliacao-imagem {
    max-width: 250px;
    border-radius: 8px;
    border: 2px solid rgba(106, 59, 191, 0.2);
}

/* Mensagem sem resultados */
.no-results {
    text-align: center;
    padding: 80px 40px;
    background: var(--cinza-card);
    border-radius: 12px;
    border: 2px dashed rgba(106, 59, 191, 0.3);
}

.no-results i {
    font-size: 3.5em;
    color: var(--roxo);
    margin-bottom: 25px;
    opacity: 0.5;
}

.no-results p {
    font-size: 1.2em;
    color: var(--texto-cinza);
    margin-bottom: 10px;
}

/* Botão Ver Mais */
.ver-mais-btn {
    display: block;
    margin: 40px auto 20px;
    padding: 14px 28px;
    background: var(--roxo);
    color: var(--branco);
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

/* Footer */
.footer {
    margin-top: 80px;
    padding: 30px;
    text-align: center;
    border-top: 1px solid rgba(106, 59, 191, 0.1);
}

.footer p {
    color: var(--texto-cinza);
    font-size: 0.9em;
}

/* Responsividade */
@media (max-width: 1200px) {
    .main-content {
        padding: 30px;
    }
}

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
    
    .banner {
        height: 180px;
        padding-left: 20px;
    }
    
    .banner-text h2 {
        font-size: 1.8em;
    }
    
    .dashboard-nav {
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .avaliacao-header {
        flex-direction: column;
        gap: 15px;
    }
    
    .nota-container {
        align-self: flex-start;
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
    
    .filter-select {
        width: 100%;
    }
    
    .banner-button a {
        padding: 12px 20px;
        font-size: 15px;
    }
    
    .avaliacao-imagem {
        max-width: 100%;
    }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <!-- Logo do Site -->
    <img src="../img/logo.png" alt="Logo do Site" class="site-logo">
    
    <!-- Perfil do Cliente - AGORA COM DADOS DO BANCO -->
    <a href="../pages/perfilCliente.php" class="cliente-profile">
        <div class="foto-cliente">
            <?php if (!empty($foto_cliente)): ?>
                <!-- Para LONGBLOB, usamos base64 -->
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
                Painel Cliente
            </div>
        </div>
    </a>
</nav>

<!-- Conteúdo Principal -->
<div class="main-content">
    <!-- Menu de navegação -->
    <div class="dashboard-nav">
        <a href="#" class="nav-tab active">
            <i class="fas fa-star"></i> Avaliações
        </a>
        <a href="../pages/perfilCliente.php" class="nav-tab">
            <i class="fas fa-user"></i> Perfil
        </a>
        <a href="../pages/empresasCliente.php" class="nav-tab">
            <i class="fas fa-building"></i> Empresas
        </a>
        <a href="../pages/verAvaliacoes.php" class="nav-tab">
            <i class="fas fa-list"></i> Minhas Avaliações
        </a>
        <a href="../logout.php" class="nav-tab" style="color: var(--vermelho);">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </div>

    <!-- Banner COM BOTÃO COMO ANTES -->
    <div class="banner">
        <div class="banner-text">
            <h2>Avalie sua experiência.</h2>
            <p>Sua opinião faz diferença.</p>
        </div>
        <div class="banner-button">
            <a href="../pages/avaliar.php">Avaliar Produto</a>
        </div>
    </div>

    <!-- Filtro -->
    <div class="filter-section">
        <label for="filtro">Filtrar por classificação:</label>
        <form method="GET">
            <select name="filtro" id="filtro" class="filter-select" onchange="this.form.submit()">
                <option value="tudo" <?= $filtro=='tudo'?'selected':'' ?>>Todas</option>
                <option value="Cosméticos" <?= $filtro=='Cosméticos'?'selected':'' ?>>Cosméticos</option>
                <option value="Tecnologia" <?= $filtro=='Tecnologia'?'selected':'' ?>>Tecnologia</option>
                <option value="Alimentos" <?= $filtro=='Alimentos'?'selected':'' ?>>Alimentos</option>
                <option value="Vestuário" <?= $filtro=='Vestuário'?'selected':'' ?>>Vestuário</option>
                <option value="Outros" <?= $filtro=='Outros'?'selected':'' ?>>Outros</option>
            </select>
        </form>
    </div>

    <!-- Avaliações -->
    <div class="avaliacoes-section">
        <h2 class="section-title">Avaliações Recentes</h2>
        
        <div class="avaliacoes-grid">
            <?php if ($result_feed && $result_feed->num_rows > 0): ?>
                <?php 
                $contador = 0;
                while ($row = $result_feed->fetch_assoc()): 
                    $contador++;
                ?>
                    <div class="avaliacao-card">
                        <!-- Checkbox oculto para controlar expansão -->
                        <input type="checkbox" id="expand-<?= $contador ?>" class="details-toggle">
                        
                        <label for="expand-<?= $contador ?>" class="details-label">
                            <div class="expand-icon">▼</div>
                            
                            <div class="avaliacao-header">
                                <div class="produto-info">
                                    <?php if ($row['disponibilidade'] === 'indisponivel'): ?>
                                        <h3 class="produto-indisponivel">
                                            <i class="fas fa-times-circle"></i> <?= htmlspecialchars($row['produto_nome']) ?>
                                        </h3>
                                    <?php else: ?>
                                        <h3><i class="fas fa-box" style="color: var(--roxo);"></i> <?= htmlspecialchars($row['produto_nome']) ?></h3>
                                    <?php endif; ?>
                                    
                                    <div class="empresa-info">
                                        <i class="fas fa-store" style="color: var(--laranja);"></i> 
                                        <?= htmlspecialchars($row['empresa_nome']) ?>
                                    </div>
                                    
                                    <div class="cliente-info-small">
                                        <i class="fas fa-user" style="color: var(--roxo);"></i> 
                                        <?= htmlspecialchars($row['user_cliente'] ?: "Anônimo") ?>
                                    </div>
                                </div>
                                
                                <div class="nota-container">
                                    <!-- BADGE COM ESTRELAS VISUAIS - IGUAL AO PAINEL DA EMPRESA -->
                                    <div class="badge-estrelas">
                                        <!-- CHAMADA DA FUNÇÃO GERAR ESTRELAS -->
                                        <?= gerarEstrelas($row['nota']) ?>
                                        <!-- SEM O NÚMERO DA NOTA -->
                                    </div>
                                    <div class="classificacao-badge">
                                        <?= htmlspecialchars($row['classificacao'] ?? 'Outros') ?>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="avaliacao-titulo">
                                "<?= htmlspecialchars($row['titulo']) ?>"
                            </div>
                        </label>
                        
                        <!-- Conteúdo expansível -->
                        <div class="details-content">
                            <div class="avaliacao-descricao">
                                <?= nl2br(htmlspecialchars($row['descricao'])) ?>
                            </div>
                            
                            <?php if (!empty($row['imagem'])): ?>
                                <img src="data:image/jpeg;base64,<?= base64_encode($row['imagem']) ?>" 
                                     class="avaliacao-imagem" 
                                     alt="Imagem da avaliação">
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-results">
                    <i class="fas fa-inbox"></i>
                    <p>Nenhuma avaliação encontrada.</p>
                    <p>Seja o primeiro a avaliar um produto!</p>
                </div>
            <?php endif; ?>
        </div>
        
        <?php if ($result_feed && $result_feed->num_rows > 10): ?>
            <button id="btnVerMais" class="ver-mais-btn" onclick="verMais()">
                <i class="fas fa-chevron-down"></i> Ver mais avaliações
            </button>
        <?php endif; ?>
    </div>


<script>
// Função simples para o botão "Ver Mais"
function verMais() {
    const todasAvaliacoes = document.querySelectorAll('.avaliacao-card');
    const btnVerMais = document.getElementById('btnVerMais');
    
    // Contar quantas estão visíveis
    let limiteAtual = 10;
    
    // Mostrar mais 10 avaliações
    todasAvaliacoes.forEach((avaliacao, index) => {
        if (index < limiteAtual + 10) {
            avaliacao.style.display = 'block';
        }
    });
    
    // Esconder botão se todas já foram mostradas
    if (limiteAtual + 10 >= todasAvaliacoes.length) {
        btnVerMais.style.display = 'none';
    }
}

// Inicializar - mostrar apenas as primeiras 10 avaliações
document.addEventListener('DOMContentLoaded', function() {
    const todasAvaliacoes = document.querySelectorAll('.avaliacao-card');
    const btnVerMais = document.getElementById('btnVerMais');
    
    if (todasAvaliacoes.length > 10 && btnVerMais) {
        todasAvaliacoes.forEach((avaliacao, index) => {
            if (index >= 10) {
                avaliacao.style.display = 'none';
            }
        });
    }
});
</script>

</body>
</html>

<?php $conexao->close(); ?>