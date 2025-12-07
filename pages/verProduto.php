<?php
session_start();
require '../processos/conexao.php';

// Verifica login
if (!isset($_SESSION['id_empresa'])) {
    header("Location: /TCC/pages/login.php");
    exit;
}

$id_empresa = $_SESSION['id_empresa'];
$nome_empresa = $_SESSION['nome'] ?? 'Empresa';

// Buscar foto da empresa
$empresa_query = $conexao->query("SELECT foto FROM empresa WHERE id_empresa = '$id_empresa'");
$empresa_data = $empresa_query->fetch_assoc();
$foto_empresa = $empresa_data['foto'] ?? null;

// Buscar produtos da empresa
$sql = $conexao->prepare("
    SELECT id_produto, nome, descricao, foto
    FROM produto
    WHERE empresa_id = ?
    ORDER BY id_produto DESC
");

$sql->bind_param("i", $id_empresa);
$sql->execute();
$produtos = $sql->get_result();

// Contar produtos para estatísticas
$count_query = $conexao->query("
    SELECT COUNT(*) as total FROM produto WHERE empresa_id = '$id_empresa'
");
$count_data = $count_query->fetch_assoc();
$total_produtos = $count_data['total'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Meus Produtos - <?= htmlspecialchars($nome_empresa) ?></title>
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

.welcome-header { margin-bottom: 30px; }
.welcome-header h1 { 
    font-size: 2.4em; 
    margin-bottom: 10px; 
    color: var(--branco); 
    display: flex;
    align-items: center;
    gap: 15px;
}
.welcome-header p { 
    color: var(--texto-cinza); 
    font-size: 1.1em; 
}

/* Estatísticas */
.stats-section { margin-bottom: 40px; }
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 25px;
    text-align: center;
}

.stat-card {
    background: var(--cinza-card);
    padding: 25px 20px;
    border-radius: 12px;
    border: 1px solid rgba(126, 217, 87, 0.1);
    text-decoration: none;
    color: var(--branco);
}

.stat-card:first-child { border: 2px solid var(--verde); }
.stat-value { 
    font-size: 2.5em; 
    font-weight: 700; 
    margin-bottom: 10px; 
}
.stat-card:first-child .stat-value { color: var(--verde); }
.stat-card:nth-child(2) .stat-value { color: var(--laranja); }
.stat-card:nth-child(3) .stat-value { color: var(--roxo); }
.stat-card:nth-child(4) .stat-value { color: var(--verde); }

.stat-label { 
    color: var(--texto-cinza); 
    font-size: 0.9em; 
}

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

.nav-tab.active { 
    color: var(--verde); 
    background: rgba(126, 217, 87, 0.15); 
}

/* Grid de Produtos */
.produtos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 25px;
    margin-top: 30px;
}

/* CARD */
.card {
    background: var(--cinza-card);
    padding: 20px;
    border-radius: 12px;
    border: 1px solid rgba(126, 217, 87, 0.1);
}

/* IMAGEM */
.card-img-container {
    width: 100%;
    height: 220px;
    border-radius: 10px;
    overflow: hidden;
    background: #222;
    margin-bottom: 20px;
    border: 1px solid rgba(255, 255, 255, 0.08);
}

.card-img-container img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* TITULO */
.card-title {
    font-size: 1.3em;
    font-weight: 600;
    margin-bottom: 10px;
    color: var(--branco);
    display: flex;
    align-items: center;
    gap: 10px;
}

/* DESCRIÇÃO */
.card-desc {
    color: var(--texto-cinza);
    margin-bottom: 20px;
    line-height: 1.5;
    font-size: 0.95em;
    height: 60px;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
}

/* BOTÕES */
.card-actions {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.9em;
}

.btn-edit {
    background: var(--roxo);
    color: var(--branco);
    flex: 1;
    justify-content: center;
}

.btn-del {
    background: #d9534f;
    color: var(--branco);
    flex: 1;
    justify-content: center;
}

/* Sem produtos */
.no-produtos {
    text-align: center;
    padding: 80px 40px;
    background: var(--cinza-card);
    border-radius: 12px;
    border: 2px dashed rgba(126, 217, 87, 0.3);
    grid-column: 1 / -1;
}

.no-produtos i {
    font-size: 4em;
    color: var(--laranja);
    margin-bottom: 20px;
}

.no-produtos h2 {
    font-size: 1.8em;
    margin-bottom: 10px;
    color: var(--branco);
}

.no-produtos p {
    color: var(--texto-cinza);
    margin-bottom: 30px;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

/* Botão Novo Produto */
.btn-new {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    background: linear-gradient(90deg, var(--verde), #6bc346);
    color: var(--preto);
    text-decoration: none;
    padding: 12px 25px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 600;
}

/* Responsivo */
@media (max-width: 1200px) { 
    .stats-grid { grid-template-columns: repeat(2, 1fr); }
    .produtos-grid { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
}

@media (max-width: 768px) { 
    .stats-grid { grid-template-columns: 1fr; }
    .produtos-grid { grid-template-columns: 1fr; }
    .main-content { padding: 25px 20px; }
    .navbar { padding: 15px 20px; }
    .dashboard-nav { flex-wrap: wrap; }
    .welcome-header h1 { font-size: 2em; }
    .card-actions { flex-direction: column; }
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
                <div class="foto-placeholder"><?= strtoupper(substr($nome_empresa, 0, 1)) ?></div>
            <?php endif; ?>
        </div>
        <div class="empresa-nome"><?= htmlspecialchars($nome_empresa) ?></div>
    </a>
</nav>

<div class="main-content">
    <div class="welcome-header">
        <h1><i class="fas fa-box"></i> Meus Produtos</h1>
        <p>Gerencie todos os produtos cadastrados da sua empresa</p>
    </div>

    <!-- Menu de Navegação -->
    <div class="dashboard-nav">
        <a href="../pages/painelEmpresa.php" class="nav-tab"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="#" class="nav-tab active"><i class="fas fa-box"></i> Produtos</a>
        <a href="../pages/cadastroProduto.php" class="nav-tab"><i class="fas fa-plus-circle"></i> Novo Produto</a>
        <a href="../logout.php" class="nav-tab" style="color: #ff6b6b;"><i class="fas fa-sign-out-alt"></i> Sair</a>
    </div>

    

    

    <!-- Grid de Produtos -->
    <div class="produtos-grid">
        <?php if ($produtos && $produtos->num_rows > 0): ?>
            <?php while($p = $produtos->fetch_assoc()): ?>
                <?php
                    // Processamento da imagem
                    $foto = $p['foto'];
                    $imagem_final = null;

                    if (!empty($foto)) {
                        // Verifica se já é base64
                        if (preg_match('/^[A-Za-z0-9\/\r\n+]*={0,2}$/', $foto)) {
                            $imagem_final = $foto;
                        } else {
                            $imagem_final = base64_encode($foto);
                        }
                    }
                ?>

                <div class="card">
                    <!-- Imagem do Produto -->
                    <div class="card-img-container">
                        <?php if (!empty($p['foto'])): ?>
                            <img src="data:image/jpeg;base64,<?= $imagem_final ?>" 
                                 alt="<?= htmlspecialchars($p['nome']) ?>">
                        <?php else: ?>
                            <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#2a2a2a;">
                                <i class="fas fa-box" style="font-size: 3em; color: var(--texto-cinza);"></i>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Informações do Produto -->
                    <div class="card-title">
                        <i class="fas fa-cube" style="color: var(--verde);"></i>
                        <?= htmlspecialchars($p['nome']) ?>
                    </div>
                    
                    <div class="card-desc">
                        <?= htmlspecialchars($p['descricao']) ?>
                    </div>

                    <!-- Botões de Ação -->
                    <div class="card-actions">
                        <a class="btn btn-edit" 
                           href="../pages/editarProduto.php?id=<?= $p['id_produto'] ?>">
                            <i class="fas fa-edit"></i> Editar
                        </a>

                        <a class="btn btn-del" 
                           href="../processos/excluirProduto.php?id=<?= $p['id_produto'] ?>"
                           onclick="return confirm('Tem certeza? Isto marcará o produto como indisponível, mas as avaliações serão mantidas.')">
                            <i class="fas fa-trash"></i> Excluir
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="no-produtos">
                <i class="fas fa-box-open"></i>
                <h2>Nenhum produto encontrado</h2>
                <p>Você ainda não cadastrou nenhum produto. Comece agora mesmo adicionando seu primeiro produto!</p>
                <a href="../pages/cadastroProduto.php" class="btn-new">
                    <i class="fas fa-plus"></i> Cadastrar Primeiro Produto
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>

<?php 
$sql->close();
$conexao->close();
?>