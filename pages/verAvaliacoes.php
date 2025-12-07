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

// Buscar avaliações do cliente
$sql_avaliacoes = "
    SELECT 
        a.id_avaliacao, 
        a.titulo, 
        a.descricao, 
        a.nota,
        a.imagem,
        a.data_avaliacao,
        COALESCE(p.nome, 'Produto Indisponível') AS produto_nome,
        COALESCE(e.nome, 'Empresa Não Encontrada') AS empresa_nome,
        e.classificacao,
        CASE 
            WHEN p.id_produto IS NULL THEN 'indisponivel'
            ELSE 'disponivel'
        END AS disponibilidade
    FROM avaliacao a
    LEFT JOIN produto p ON a.produto_id = p.id_produto
    LEFT JOIN empresa e ON a.empresa_id = e.id_empresa
    WHERE a.cliente_id = '$id_cliente'
    ORDER BY a.id_avaliacao DESC
";

$result_avaliacoes = $conexao->query($sql_avaliacoes);
$total_avaliacoes = $result_avaliacoes ? $result_avaliacoes->num_rows : 0;

// Função para gerar estrelas
function gerarEstrelas($nota) {
    $nota = floatval($nota);
    $html = '';
    
    for ($i = 1; $i <= 5; $i++) {
        if ($i <= $nota) {
            $html .= '<i class="fas fa-star" style="color: #ffbd59;"></i>';
        } elseif ($i - 0.5 <= $nota) {
            $html .= '<i class="fas fa-star-half-alt" style="color: #ffbd59;"></i>';
        } else {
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
<title>Minhas Avaliações</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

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
    --roxo-claro: #8e5ce6;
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
    background: linear-gradient(180deg, var(--roxo), var(--roxo-claro));
    border-radius: 6px;
    border: 2px solid var(--preto);
}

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
    background: linear-gradient(135deg, var(--roxo), var(--roxo-claro));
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

/* Título da página */
.page-header {
    text-align: center;
    margin-bottom: 50px;
}

.page-title {
    font-size: 2.2em;
    font-weight: 700;
    margin-bottom: 15px;
    color: var(--branco);
}

.page-subtitle {
    font-size: 1.1em;
    color: var(--texto-cinza);
    margin-bottom: 20px;
}

.avaliacoes-count {
    background: var(--roxo);
    color: var(--branco);
    padding: 8px 20px;
    border-radius: 30px;
    font-size: 1.1em;
    font-weight: 600;
    display: inline-block;
    box-shadow: 0 4px 15px rgba(106, 59, 191, 0.3);
}

/* Filtro */
.filter-section { 
    margin-bottom: 40px; 
    display: flex;
    justify-content: center;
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

/* GRID DE AVALIAÇÕES - ESTILO ATUALIZADO */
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
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
    gap: 25px;
}

.avaliacao-card {
    background: var(--cinza-card);
    border-radius: 15px;
    padding: 25px;
    border: 1px solid rgba(106, 59, 191, 0.1);
    position: relative;
    overflow: hidden;
}

.avaliacao-header {
    display: flex;
    align-items: flex-start;
    gap: 20px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(106, 59, 191, 0.1);
}

.produto-image {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    object-fit: cover;
    border: 3px solid var(--roxo);
}

.produto-image-placeholder {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--roxo), var(--roxo-claro));
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--branco);
    font-size: 28px;
    border: 3px solid var(--roxo);
}

.avaliacao-info {
    flex: 1;
}

.produto-name {
    font-size: 1.3em;
    font-weight: 600;
    color: var(--branco);
    margin-bottom: 8px;
}

.produto-indisponivel {
    color: var(--vermelho);
    display: flex;
    align-items: center;
    gap: 8px;
}

.empresa-info {
    color: var(--texto-cinza);
    font-size: 0.95em;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}

.classificacao-badge {
    background: rgba(106, 59, 191, 0.2);
    color: var(--roxo);
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 0.85em;
    font-weight: 500;
    border: 1px solid rgba(106, 59, 191, 0.3);
    display: inline-block;
}

/* Estrelas */
.estrelas-container {
    margin: 15px 0;
}

.badge-estrelas {
    display: flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 189, 89, 0.1);
    padding: 8px 14px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 0.9em;
    width: fit-content;
}

.badge-estrelas i {
    font-size: 0.9em;
    color: var(--laranja) !important;
}

/* Título e descrição */
.avaliacao-titulo {
    font-size: 1.1em;
    font-weight: 500;
    margin-bottom: 15px;
    color: var(--branco);
    font-style: italic;
}

.avaliacao-descricao {
    color: var(--texto-cinza);
    line-height: 1.6;
    margin-bottom: 20px;
    font-size: 0.95em;
    max-height: 80px;
    overflow: hidden;
    position: relative;
}

.avaliacao-descricao::after {
    content: "";
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    height: 20px;
    background: linear-gradient(to bottom, transparent, var(--cinza-card));
}

/* Imagem da avaliação */
.avaliacao-imagem-container {
    margin: 15px 0;
}

.avaliacao-imagem {
    max-width: 100%;
    max-height: 200px;
    border-radius: 8px;
    border: 2px solid rgba(106, 59, 191, 0.2);
}

/* Botões de ação */
.avaliacao-actions {
    display: flex;
    gap: 10px;
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid rgba(106, 59, 191, 0.1);
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    flex: 1;
    justify-content: center;
}

.btn-edit {
    background: var(--laranja);
    color: var(--preto);
}

.btn-delete {
    background: var(--vermelho);
    color: var(--branco);
}

.action-btn:hover {
    opacity: 0.9;
    transform: translateY(-2px);
    transition: all 0.3s ease;
}

/* Data da avaliação */
.avaliacao-data {
    color: var(--texto-cinza);
    font-size: 0.85em;
    margin-top: 10px;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Mensagem sem avaliações */
.no-avaliacoes {
    text-align: center;
    padding: 80px 40px;
    background: var(--cinza-card);
    border-radius: 12px;
    border: 2px dashed rgba(106, 59, 191, 0.3);
    grid-column: 1 / -1;
}

.no-avaliacoes i {
    font-size: 3.5em;
    color: var(--roxo);
    margin-bottom: 25px;
    opacity: 0.5;
}

.no-avaliacoes h3 {
    font-size: 1.4em;
    margin-bottom: 10px;
    font-weight: 600;
    color: var(--branco);
}

.no-avaliacoes p {
    font-size: 1.2em;
    color: var(--texto-cinza);
    margin-bottom: 10px;
}

.first-review-link {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 24px;
    background: var(--roxo);
    color: var(--branco);
    text-decoration: none;
    border-radius: 8px;
    font-weight: 500;
}

.first-review-link:hover {
    background: var(--roxo-claro);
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
    
    .avaliacoes-grid {
        grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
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
    
    .dashboard-nav {
        flex-wrap: wrap;
        gap: 10px;
    }
    
    .nav-tab {
        padding: 8px 16px;
        font-size: 14px;
    }
    
    .page-title {
        font-size: 1.8em;
    }
    
    .avaliacoes-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .avaliacao-header {
        flex-direction: column;
        align-items: center;
        text-align: center;
        gap: 15px;
    }
    
    .avaliacao-info {
        text-align: center;
    }
    
    .badge-estrelas {
        margin: 0 auto;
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
    
    .avaliacao-card {
        padding: 20px;
    }
    
    .avaliacao-actions {
        flex-direction: column;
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
                Minhas Avaliações
            </div>
        </div>
    </a>
</nav>

<!-- Conteúdo Principal -->
<div class="main-content">
    <!-- Menu de navegação -->
    <div class="dashboard-nav">
        <a href="../paineis/painel_cliente.php" class="nav-tab">
            <i class="fas fa-star"></i> Avaliações
        </a>
        <a href="../pages/perfilCliente.php" class="nav-tab">
            <i class="fas fa-user"></i> Perfil
        </a>
        <a href="../pages/empresas.php" class="nav-tab">
            <i class="fas fa-building"></i> Empresas
        </a>
        <a href="../pages/verAvaliacoes.php" class="nav-tab active">
            <i class="fas fa-list"></i> Minhas avaliações
        </a>
        <a href="../logout.php" class="nav-tab" style="color: var(--vermelho);">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </div>

    <!-- Header da Página -->
    <div class="page-header">
        <h1 class="page-title">Minhas Avaliações</h1>
        <p class="page-subtitle">Todas as avaliações que você realizou</p>
    </div>

    <!-- Grid de Avaliações -->
    <div class="avaliacoes-section">
        <div class="avaliacoes-grid">
            <?php if ($result_avaliacoes && $result_avaliacoes->num_rows > 0): ?>
                <?php while ($avaliacao = $result_avaliacoes->fetch_assoc()): ?>
                    <div class="avaliacao-card">
                        <div class="avaliacao-header">
                            <?php if (!empty($avaliacao['imagem'])): ?>
                                <img src="data:image/jpeg;base64,<?= base64_encode($avaliacao['imagem']) ?>" 
                                     alt="Imagem da avaliação" 
                                     class="produto-image">
                            <?php else: ?>
                                <div class="produto-image-placeholder">
                                    <i class="fas fa-box"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="avaliacao-info">
                                <?php if ($avaliacao['disponibilidade'] === 'indisponivel'): ?>
                                    <h3 class="produto-name produto-indisponivel">
                                        <i class="fas fa-times-circle"></i> <?= htmlspecialchars($avaliacao['produto_nome']) ?>
                                    </h3>
                                <?php else: ?>
                                    <h3 class="produto-name"><?= htmlspecialchars($avaliacao['produto_nome']) ?></h3>
                                <?php endif; ?>
                                
                                <div class="empresa-info">
                                    <i class="fas fa-store"></i>
                                    <?= htmlspecialchars($avaliacao['empresa_nome']) ?>
                                    <span class="classificacao-badge">
                                        <?= htmlspecialchars($avaliacao['classificacao'] ?? 'Outros') ?>
                                    </span>
                                </div>
                                
                                <?php if (isset($avaliacao['data_avaliacao'])): ?>
                                    <div class="avaliacao-data">
                                        <i class="far fa-calendar"></i>
                                        <?= date('d/m/Y', strtotime($avaliacao['data_avaliacao'])) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Estrelas -->
                        <div class="estrelas-container">
                            <div class="badge-estrelas">
                                <?= gerarEstrelas($avaliacao['nota']) ?>
                            </div>
                        </div>
                        
                        <!-- Título -->
                        <h4 class="avaliacao-titulo">"<?= htmlspecialchars($avaliacao['titulo']) ?>"</h4>
                        
                        <!-- Descrição -->
                        <div class="avaliacao-descricao">
                            <?= nl2br(htmlspecialchars($avaliacao['descricao'])) ?>
                        </div>
                        
                        <!-- Botões de ação -->
                        <div class="avaliacao-actions">
                            <a href="../pages/editarAvaliacao.php?id=<?= $avaliacao['id_avaliacao'] ?>" class="action-btn btn-edit">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            <a href="../processos/excluirAvaliacao.php?id=<?= $avaliacao['id_avaliacao'] ?>" 
                               class="action-btn btn-delete"
                               onclick="return confirm('Tem certeza que deseja excluir esta avaliação?');">
                                <i class="fas fa-trash"></i> Excluir
                            </a>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-avaliacoes">
                    <i class="fas fa-inbox"></i>
                    <h3>Você ainda não fez nenhuma avaliação</h3>
                    <a href="../pages/avaliar.php" class="first-review-link">
                        <i class="fas fa-plus"></i> Fazer minha primeira avaliação
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

<script>
// Adicionar classe ativa ao clicar em links do menu
document.querySelectorAll('.nav-tab').forEach(tab => {
    tab.addEventListener('click', function() {
        document.querySelectorAll('.nav-tab').forEach(t => t.classList.remove('active'));
        this.classList.add('active');
    });
});
</script>

</body>
</html>

<?php $conexao->close(); ?>