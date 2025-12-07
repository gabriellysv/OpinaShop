<?php
session_start();
require '../processos/conexao.php';

// Verifica login do admin
if (!isset($_SESSION['id_admin'])) {
    header("Location: ../pages/login.php");
    exit;
}

$nome_admin = $_SESSION['nome'] ?? 'Admin';

// CONSULTA ESTATÍSTICAS
$sql_total_empresas = "SELECT COUNT(*) AS total FROM empresa";
$sql_total_clientes = "SELECT COUNT(*) AS total FROM cliente";
$sql_total_avaliacoes = "SELECT COUNT(*) AS total FROM avaliacao";
$sql_total_produtos = "SELECT COUNT(*) AS total FROM produto";

$total_empresas = $conexao->query($sql_total_empresas)->fetch_assoc()['total'];
$total_clientes = $conexao->query($sql_total_clientes)->fetch_assoc()['total'];
$total_avaliacoes = $conexao->query($sql_total_avaliacoes)->fetch_assoc()['total'];
$total_produtos = $conexao->query($sql_total_produtos)->fetch_assoc()['total'];

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Admin - Opinashop</title>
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

/* SCROLLBAR */
::-webkit-scrollbar {
    width: 12px;
    height: 12px;
}

::-webkit-scrollbar-track {
    background: var(--preto);
    border-left: 1px solid rgba(106, 59, 191, 0.1);
}

::-webkit-scrollbar-thumb {
    background: #8e5ce6;
    border-radius: 6px;
    border: 2px solid var(--preto);
}

::-webkit-scrollbar-corner {
    background: var(--preto);
}

* {
    scrollbar-width: thin;
    scrollbar-color: var(--roxo) var(--preto);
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

.admin-profile {
    display: flex;
    align-items: center;
    gap: 15px;
    text-decoration: none;
}

.foto-admin {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    overflow: hidden;
    border: 2px solid var(--laranja);
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--laranja);
}

.foto-admin i {
    font-size: 24px;
    color: var(--branco);
}

.admin-info {
    text-align: right;
}

.admin-nome {
    font-size: 18px;
    font-weight: 600;
    color: var(--branco);
    margin-bottom: 5px;
}

.admin-status {
    font-size: 14px;
    color: var(--roxo);
    display: flex;
    align-items: center;
    gap: 8px;
}

.status-dot {
    width: 10px;
    height: 10px;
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
    gap: 15px;
    margin-bottom: 40px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(106, 59, 191, 0.1);
    flex-wrap: wrap;
}

.nav-tab {
    color: var(--texto-cinza);
    text-decoration: none;
    font-size: 15px;
    font-weight: 500;
    padding: 12px 24px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    gap: 10px;
    border: 1px solid transparent;
}

.nav-tab.admin-active {
    color: var(--roxo);
    background: hsla(261, 100%, 84%, 0.15);
    border-color: var(--roxo);
}

.nav-tab.logout {
    color: var(--vermelho);
}

/* Cards de Estatísticas */
.stats-section {
    margin-bottom: 40px;
}

.section-title {
    font-size: 1.5em;
    font-weight: 600;
    margin-bottom: 30px;
    color: var(--branco);
    text-align: center;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.section-title i {
    color: #8e5ce6;
}

.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 25px;
    margin-bottom: 40px;
}

.stat-card {
    background: var(--cinza-card);
    border-radius: 15px;
    padding: 30px 25px;
    border: 1px solid rgba(106, 59, 191, 0.1);
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 4px;
    background:  #ffbd59;
}

.stat-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 20px;
    font-size: 24px;
}

.stat-icon.empresas { background: rgba(126, 217, 87, 0.15); color: var(--verde); }
.stat-icon.clientes { background: rgba(255, 189, 89, 0.15); color: var(--laranja); }
.stat-icon.produtos { background: rgba(106, 59, 191, 0.15); color: var(--roxo); }
.stat-icon.avaliacoes { background: rgba(255, 189, 89, 0.15); color: var(--laranja); }

.stat-number {
    font-size: 2.5em;
    font-weight: 700;
    color: var(--branco);
    margin-bottom: 5px;
}

.stat-label {
    font-size: 1.1em;
    color: var(--texto-cinza);
    margin-bottom: 15px;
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
    
    .foto-admin {
        width: 45px;
        height: 45px;
    }
    
    .main-content {
        padding: 25px 20px;
    }
    
    .dashboard-nav {
        gap: 10px;
    }
    
    .nav-tab {
        padding: 10px 15px;
        font-size: 14px;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 480px) {
    .navbar {
        flex-direction: column;
        gap: 15px;
        padding: 15px;
    }
    
    .admin-info {
        text-align: center;
    }
    
    .dashboard-nav {
        flex-direction: column;
        align-items: stretch;
    }
    
    .nav-tab {
        justify-content: center;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
    <!-- Logo do Site -->
    <img src="../img/logo.png" alt="Logo do Site" class="site-logo">
    
    <!-- Perfil do Admin -->
    <div class="admin-profile">
        <div class="foto-admin">
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="admin-info">
            <div class="admin-nome"><?= htmlspecialchars($nome_admin) ?></div>
            <div class="admin-status">
                <span class="status-dot"></span>
                Administrador
            </div>
        </div>
    </div>
</nav>

<!-- Conteúdo Principal -->
<div class="main-content">
    <!-- Menu de navegação -->
    <div class="dashboard-nav">
        <a href="#" class="nav-tab admin-active">
            <i class="fas fa-tachometer-alt"></i> Dashboard
        </a>
        <a href="../pages/empresasAdmin.php" class="nav-tab">
            <i class="fas fa-building"></i> Empresas
        </a>
        <a href="../pages/cadastroEmpresa.php" class="nav-tab">
            <i class="fas fa-plus-circle"></i> Nova Empresa
        </a>
        
        <a href="../logout.php" class="nav-tab logout">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </div>

    <!-- Cards de Estatísticas -->
    <div class="stats-section">
        <h2 class="section-title">
            <i class="fas fa-chart-bar"></i> Estatísticas Gerais
        </h2>
        
        <div class="stats-grid">
            <!-- Empresas -->
            <div class="stat-card">
                <div class="stat-icon empresas">
                    <i class="fas fa-building"></i>
                </div>
                <div class="stat-number"><?= $total_empresas ?></div>
                <div class="stat-label">Empresas Cadastradas</div>
            </div>
            
            <!-- Clientes -->
            <div class="stat-card">
                <div class="stat-icon clientes">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?= $total_clientes ?></div>
                <div class="stat-label">Clientes Registrados</div>
            </div>
            
            <!-- Produtos -->
            <div class="stat-card">
                <div class="stat-icon produtos">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-number"><?= $total_produtos ?></div>
                <div class="stat-label">Produtos Cadastrados</div>
            </div>
            
            <!-- Avaliações -->
            <div class="stat-card">
                <div class="stat-icon avaliacoes">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-number"><?= $total_avaliacoes ?></div>
                <div class="stat-label">Avaliações Realizadas</div>
            </div>
        </div>
    </div>

</body>
</html>

<?php $conexao->close(); ?>