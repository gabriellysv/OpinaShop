<?php
session_start();
require '../processos/conexao.php';

// Verifica se a sessão da empresa existe
if (!isset($_SESSION['id_empresa'])) {
    header("Location: ../pages/login_empresa.php");
    exit;
}

$id_empresa = $_SESSION['id_empresa'];
$nome_empresa = $_SESSION['nome'] ?? 'Empresa';

// FUNÇÃO GERAR ESTRELAS - VERSÃO SIMPLIFICADA E TESTADA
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

// Buscar foto da empresa
$empresa_query = $conexao->query("SELECT foto FROM empresa WHERE id_empresa = '$id_empresa'");
$empresa_data = $empresa_query->fetch_assoc();
$foto_empresa = $empresa_data['foto'] ?? null;

// Estatísticas
$stats= $conexao->query("
    SELECT 
        (SELECT COUNT(*) FROM produto WHERE empresa_id = '$id_empresa') AS total_produtos,
        (SELECT COUNT(*) FROM avaliacao a 
         JOIN produto p ON a.produto_id = p.id_produto 
         WHERE p.empresa_id = '$id_empresa') AS total_avaliacoes,
        (SELECT COALESCE(AVG(a.nota), 0) FROM avaliacao a 
         JOIN produto p ON a.produto_id = p.id_produto 
         WHERE p.empresa_id = '$id_empresa') AS media_notas,
        (SELECT COUNT(DISTINCT a.cliente_id) FROM avaliacao a 
         JOIN produto p ON a.produto_id = p.id_produto 
         WHERE p.empresa_id = '$id_empresa') AS clientes_avaliaram
")->fetch_assoc();

// Últimas avaliações
$avaliacoes = $conexao->query("
    SELECT 
        a.titulo, 
        a.descricao, 
        a.nota, 
        a.id_avaliacao, 
        a.imagem AS avaliacao_imagem,
        c.user AS cliente_nome,
        p.nome AS produto_nome
    FROM avaliacao a
    JOIN produto p ON a.produto_id = p.id_produto
    JOIN cliente c ON a.cliente_id = c.id_cliente
    WHERE p.empresa_id = '$id_empresa'
    ORDER BY a.id_avaliacao DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Painel Empresa - <?= htmlspecialchars($nome_empresa) ?></title>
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

/* Navbar */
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

/* Conteúdo */
.main-content { padding: 40px; max-width: 1400px; margin: 0 auto; }

.welcome-header { margin-bottom: 50px; text-align: center; }
.welcome-header h1 { font-size: 2.4em; margin-bottom: 15px; color: var(--branco); }
.welcome-header p { color: var(--texto-cinza); font-size: 1.2em; max-width: 600px; margin: 0 auto; }

/* Menu */
.dashboard-nav {
    display: flex;
    justify-content: center;
    gap: 20px;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(126, 217, 87, 0.1);
}

.nav-tab {
    color: var(--texto-cinza);
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-tab:hover { color: var(--branco); background: rgba(126, 217, 87, 0.1); }
.nav-tab.active { color: var(--verde); background: rgba(126, 217, 87, 0.15); }

/* Estatísticas */
.stats-section { margin-bottom: 60px; }
.section-title { font-size: 1.5em; margin-bottom: 30px; text-align: center; }

.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
    text-align: center;
}

.stat-card {
    background: var(--cinza-card);
    padding: 30px 20px;
    border-radius: 12px;
    border: 1px solid rgba(126, 217, 87, 0.1);
    text-decoration: none;
    color: var(--branco);
}

.stat-card:first-child { border: 2px solid var(--verde); }
.stat-value { font-size: 3em; font-weight: 700; margin-bottom: 15px; }
.stat-card:first-child .stat-value { color: var(--verde); }
.stat-card:nth-child(2) .stat-value { color: var(--laranja); }
.stat-card:nth-child(3) .stat-value { color: var(--roxo); }
.stat-card:nth-child(4) .stat-value { color: var(--verde); }

/* Botão ação */
.quick-action {
    background: var(--cinza-card);
    border-radius: 12px;
    padding: 30px;
    margin: 40px 0 60px;
    text-align: center;
    border: 1px solid rgba(126, 217, 87, 0.1);
}

.action-btn {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: linear-gradient(90deg, var(--verde), #6bc346);
    color: var(--preto);
    text-decoration: none;
    padding: 16px 35px;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    margin-top: 10px;
}

/* Avaliações */
.avaliacoes-grid { display: flex; flex-direction: column; gap: 25px; }

.avaliacao-card {
    background: var(--cinza-card);
    border-radius: 12px;
    padding: 30px;
    border: 1px solid rgba(126, 217, 87, 0.1);
}

.avaliacao-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(126, 217, 87, 0.1);
}

.produto-info h3 { font-size: 1.3em; margin-bottom: 10px; color: var(--branco); }
.cliente-info { color: var(--texto-cinza); font-size: 1em; }

/* BADGE COM ESTRELAS - ESTILO SIMPLES E FUNCIONAL */
.badge-estrelas {
    display: flex;
    align-items: center;
    gap: 6px;
    background: var(--laranja);
    padding: 10px 16px;
    border-radius: 20px;
    font-weight: 600;
    font-size: 1em;
    color: var(--preto);
}

.badge-estrelas i { 
    font-size: 1em; 
    color: var(--preto) !important; /* FORÇA cor preta */
}

/* ESTRELAS - ESTILO DIRETO */
.estrela-cheia { color: #ffbd59 !important; }
.estrela-meia { color: #ffbd59 !important; }
.estrela-vazia { color: #ffbd59 !important; opacity: 0.5; }

.avaliacao-titulo { 
    font-size: 1.2em; 
    margin-bottom: 20px; 
    color: var(--branco); 
    font-style: italic; 
}

.avaliacao-descricao { 
    color: var(--texto-cinza); 
    line-height: 1.6; 
    margin-bottom: 25px; 
}

.avaliacao-imagem { 
    max-width: 250px; 
    border-radius: 8px; 
    border: 2px solid rgba(126, 217, 87, 0.2); 
}

.no-avaliacoes {
    text-align: center;
    padding: 80px 40px;
    background: var(--cinza-card);
    border-radius: 12px;
    border: 2px dashed rgba(126, 217, 87, 0.3);
}

/* Responsivo */
@media (max-width: 1200px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 768px) { 
    .stats-grid { grid-template-columns: 1fr; }
    .avaliacao-header { flex-direction: column; gap: 15px; }
    .main-content { padding: 25px 20px; }
}
/* Banner - MANTIDO COMO NO ORIGINAL */
/* Banner - ALINHADO À DIREITA */
/* Banner - ALINHADO À DIREITA */
/* Banner - EXATAMENTE IGUAL AO DO CLIENTE, MAS À DIREITA */
.banner {
    width: 100%;
    height: 230px;
    border-radius: 18px;
    background: url('../img/banner-empresa.png') center/cover no-repeat;
    margin-bottom: 35px;
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: flex-end; /* ALTERADO: à direita */
    padding-right: 40px; /* ALTERADO: padding na direita */
    padding-top: 10px;
}

.banner-text { 
    z-index: 2; 
    max-width: 420px; 
    margin-bottom: 90px;
    text-align: right; /* ALTERADO: texto à direita */
}

.banner-text h2 { 
    font-size: 2.2em; 
    font-weight: 700; 
    color: var(--branco);
    text-align: right; /* ALTERADO */
}

.banner-text p { 
    font-size: 1.2em; 
    color: var(--texto-cinza);
    text-align: right; /* ALTERADO */
}

.banner-button { 
    position: absolute; 
    bottom: 20px; 
    right: 40px; /* ALTERADO: botão na direita */
}

.banner-button a {
    display: inline-block;
    padding: 12px 26px;
    font-size: 17px;
    font-weight: 600;
    border-radius: 14px;
    text-decoration: none;
    color: var(--branco);
    background: #1d1d21; /* COR EXATA DO BOTÃO DO CLIENTE */
}
</style>
</head>
<body>

<nav class="navbar">
    <img src="../img/logo.png" alt="Logo" class="site-logo">
    <a href="../pages/perfilEmpresa.php" class="empresa-profile">
        <div class="foto-empresa">
            <?php if (!empty($foto_empresa)): ?>
                <img src="<?= htmlspecialchars($foto_empresa) ?>" alt="Foto">
            <?php else: ?>
                <div href="../pages/perfilEmpresa.php/" class="foto-placeholder"><?= strtoupper(substr($nome_empresa, 0, 1)) ?></div>
            <?php endif; ?>
        </div>
        <div class="empresa-nome"><?= htmlspecialchars($nome_empresa) ?></div>
    </a>
</nav>

<div class="main-content">
    <div class="welcome-header">
        <h1>Bem-vindo, <?= htmlspecialchars($nome_empresa) ?>!</h1>
        <p>Acompanhe o desempenho dos seus produtos</p>
    </div>

    <div class="dashboard-nav">
        <a href="#" class="nav-tab active"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="../pages/verProduto.php" class="nav-tab"><i class="fas fa-box"></i> Produtos</a>
        <a href="../logout.php" class="nav-tab" style="color: #ff6b6b;"><i class="fas fa-sign-out-alt"></i> Sair</a>
    </div>

    <!-- Estatísticas -->
    <div class="stats-section">
        <h2 class="section-title">Resumo do Desempenho</h2>
        <div class="stats-grid">
            <a href="../pages/verProduto.php" class="stat-card">
                <div class="stat-value"><?= $stats['total_produtos'] ?></div>
                <div class="stat-label">Produtos Cadastrados</div>
            </a>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['total_avaliacoes'] ?></div>
                <div class="stat-label">Avaliações Recebidas</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= number_format($stats['media_notas'], 1) ?></div>
                <div class="stat-label">Média de Notas</div>
            </div>
            <div class="stat-card">
                <div class="stat-value"><?= $stats['clientes_avaliaram'] ?></div>
                <div class="stat-label">Clientes Avaliaram</div>
            </div>
        </div>
    </div>

   <!-- Banner ALINHADO À DIREITA -->
<!-- Banner EXATAMENTE IGUAL AO DO CLIENTE -->
<div class="banner">
    <div class="banner-text">
        <h2>Cadastre seus produtos.</h2>
        <p>Entenda o que seus clientes pensam.</p>
    </div>
    <div class="banner-button">
        <a href="../pages/cadastroProduto.php">Registrar Produto</a>
    </div>
</div>

    <!-- AVALIAÇÕES COM ESTRELAS -->
    <div class="avaliacoes-section">
        <h2 class="section-title">Avaliações Recentes</h2>
        
        <?php if ($avaliacoes && $avaliacoes->num_rows > 0): ?>
            <div class="avaliacoes-grid">
                <?php while ($a = $avaliacoes->fetch_assoc()): ?>
                    <div class="avaliacao-card">
                        <div class="avaliacao-header">
                            <div class="produto-info">
                                <h3>
                                    <i class="fas fa-box" style="color: var(--verde);"></i> 
                                    <?= htmlspecialchars($a['produto_nome']) ?>
                                </h3>
                                <div class="cliente-info">
                                    <i class="fas fa-user" style="color: var(--laranja);"></i> 
                                    <?= htmlspecialchars($a['cliente_nome']) ?>
                                </div>
                            </div>
                            <div class="nota-container">
                                <!-- BADGE COM ESTRELAS VISUAIS -->
                                <div class="badge-estrelas">
                                    <!-- CHAMADA DA FUNÇÃO GERAR ESTRELAS -->
                                    <?= gerarEstrelas($a['nota']) ?>
                                    <span style="margin-left: 4px; font-weight: 700; color: var(--preto);">
                                        <?= number_format($a['nota'], 1) ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="avaliacao-titulo">
                            "<?= htmlspecialchars($a['titulo']) ?>"
                        </div>
                        
                        <div class="avaliacao-descricao">
                            <?= nl2br(htmlspecialchars($a['descricao'])) ?>
                        </div>
                        
                        <?php if (!empty($a['avaliacao_imagem'])): ?>
                            <img src="data:image/jpeg;base64,<?= base64_encode($a['avaliacao_imagem']) ?>" 
                                 class="avaliacao-imagem" 
                                 alt="Imagem da avaliação">
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="no-avaliacoes">
                <i class="fas fa-comment-slash"></i>
                <p>Nenhuma avaliação recebida ainda</p>
            </div>
        <?php endif; ?>
    </div>



</body>
</html>

<?php $conexao->close(); ?>