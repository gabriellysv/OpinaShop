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

// Buscar todas as empresas
$sql_empresas = "
    SELECT id_empresa, nome, classificacao, foto 
    FROM empresa 
    ORDER BY nome ASC
";
$result_empresas = $conexao->query($sql_empresas);

// Contar total de empresas
$total_empresas = $result_empresas ? $result_empresas->num_rows : 0;

// Se necessário, resetar o ponteiro do resultado
if ($result_empresas) {
    $result_empresas->data_seek(0);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Empresas Cadastradas</title>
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

.empresas-count {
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

/* GRID DE EMPRESAS - ESTILO ATUALIZADO */
.empresas-section {
    margin-bottom: 60px;
}

.section-title {
    font-size: 1.5em;
    font-weight: 600;
    margin-bottom: 30px;
    color: var(--branco);
    text-align: center;
}

.empresas-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 25px;
}

.empresa-card {
    background: var(--cinza-card);
    border-radius: 15px;
    padding: 25px;
    border: 1px solid rgba(106, 59, 191, 0.1);
    position: relative;
    overflow: hidden;
    text-decoration: none;
    color: inherit;
    display: block;
    /* Removido o transition */
}

/* REMOVIDO O EFEITO HOVER
.empresa-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(106, 59, 191, 0.2);
    border-color: var(--roxo);
}
*/

.empresa-header {
    display: flex;
    align-items: center;
    gap: 20px;
    margin-bottom: 20px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(106, 59, 191, 0.1);
}

.empresa-image {
    width: 80px;
    height: 80px;
    border-radius: 12px;
    object-fit: cover;
    border: 3px solid var(--roxo);
}

.empresa-image-placeholder {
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

.empresa-name {
    font-size: 1.4em;
    font-weight: 600;
    color: var(--branco);
    margin-bottom: 8px;
}

.empresa-category {
    background: rgba(106, 59, 191, 0.2);
    color: var(--roxo);
    padding: 6px 15px;
    border-radius: 20px;
    font-size: 0.9em;
    font-weight: 500;
    border: 1px solid rgba(106, 59, 191, 0.3);
    display: inline-block;
}

.empresa-info {
    color: var(--texto-cinza);
    line-height: 1.6;
    margin-bottom: 25px;
    font-size: 0.95em;
}

.ver-detalhes-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: var(--roxo);
    color: var(--branco);
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    text-decoration: none;
    /* Removido o transition */
}

/* REMOVIDO O EFEITO HOVER DO BOTÃO
.ver-detalhes-btn:hover {
    background: var(--roxo-claro);
}
*/

/* Mensagem sem empresas */
.no-empresas {
    text-align: center;
    padding: 80px 40px;
    background: var(--cinza-card);
    border-radius: 12px;
    border: 2px dashed rgba(106, 59, 191, 0.3);
    grid-column: 1 / -1;
}

.no-empresas i {
    font-size: 3.5em;
    color: var(--roxo);
    margin-bottom: 25px;
    opacity: 0.5;
}

.no-empresas h3 {
    font-size: 1.4em;
    margin-bottom: 10px;
    font-weight: 600;
    color: var(--branco);
}

.no-empresas p {
    font-size: 1.2em;
    color: var(--texto-cinza);
    margin-bottom: 10px;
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
    
    .empresas-grid {
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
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
    
    .empresas-grid {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .empresa-header {
        flex-direction: column;
        text-align: center;
        gap: 15px;
    }
    
    .empresa-name {
        text-align: center;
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
    
    .empresa-card {
        padding: 20px;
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
    <!-- Menu de navegação -->
<div class="dashboard-nav">
    <a href="../paineis/painel_cliente.php" class="nav-tab">
        <i class="fas fa-star"></i> Avaliações
    </a>
    <a href="../pages/perfilCliente.php" class="nav-tab">
        <i class="fas fa-user"></i> Perfil
    </a>
    <a href="../pages/empresasCliente.php" class="nav-tab active">
        <i class="fas fa-building"></i> Empresas
    </a>
    <a href="../pages/verAvaliacoes.php" class="nav-tab">
        <i class="fas fa-list"></i> Minhas avaliações
    </a>
    <a href="../logout.php" class="nav-tab" style="color: var(--vermelho);">
        <i class="fas fa-sign-out-alt"></i> Sair
    </a>
</div>

    <!-- Header da Página -->
    <div class="page-header">
        <h1 class="page-title">Empresas Cadastradas</h1>
        <p class="page-subtitle">Empresas cadastradas em nosso site</p>
        
    </div>

    <!-- Filtro (opcional - pode ser adicionado depois) -->
    <!--
    <div class="filter-section">
        <label for="filtro">Filtrar por classificação:</label>
        <form method="GET">
            <select name="filtro" id="filtro" class="filter-select" onchange="this.form.submit()">
                <option value="tudo">Todas as categorias</option>
                <option value="Cosméticos">Cosméticos</option>
                <option value="Tecnologia">Tecnologia</option>
                <option value="Alimentos">Alimentos</option>
                <option value="Vestuário">Vestuário</option>
                <option value="Outros">Outros</option>
            </select>
        </form>
    </div>
    -->

    <!-- Grid de Empresas -->
    <div class="empresas-section">
        <div class="empresas-grid">
            <?php if ($result_empresas && $result_empresas->num_rows > 0): ?>
                <?php while ($empresa = $result_empresas->fetch_assoc()): ?>
                    <a href="../pages/empresa_detalhes.php?id=<?= $empresa['id_empresa'] ?>" class="empresa-card">
                        <div class="empresa-header">
                            <?php if (!empty($empresa['foto'])): ?>
                                <img src="<?= htmlspecialchars($empresa['foto']) ?>" 
                                     alt="<?= htmlspecialchars($empresa['nome']) ?>" 
                                     class="empresa-image">
                            <?php else: ?>
                                <div class="empresa-image-placeholder">
                                    <i class="fas fa-building"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="empresa-header-text">
                                <h3 class="empresa-name"><?= htmlspecialchars($empresa['nome']) ?></h3>
                                <div class="empresa-category">
                                    <?= htmlspecialchars($empresa['classificacao']) ?>
                                </div>
                            </div>
                        </div>
                        
                        
                        
                        <button class="ver-detalhes-btn">
                            <i class="fas fa-arrow-right"></i> Ver detalhes
                        </button>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="no-empresas">
                    <i class="fas fa-building"></i>
                    <h3>Nenhuma empresa cadastrada</h3>
                    <p>No momento não há empresas disponíveis para visualização.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    

<script>
// Removido o código JavaScript que adicionava efeitos hover
// Agora os cards são estáticos sem efeitos de mouse

// Adicionar classe ativa ao clicar em links do menu (mantido)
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