<?php
session_start();
require '../processos/conexao.php';

// Verifica se a sessão da empresa existe
if (!isset($_SESSION['id_empresa'])) {
    header("Location: ../pages/login_empresa.php");
    exit;
}

$id_empresa = $_SESSION['id_empresa'];

// Busca dados da empresa
$empresa = $conexao->query("SELECT nome, email, foto, classificacao FROM empresa WHERE id_empresa = '$id_empresa'")->fetch_assoc();

$nome_empresa = $empresa['nome'];
$email_empresa = $empresa['email'];
$foto_empresa = $empresa['foto'] ?? null;
$classificacao = $empresa['classificacao'] ?? 'Sem classificação';

// Buscar data de criação se existir na tabela
$data_criacao = '';
$result = $conexao->query("SHOW COLUMNS FROM empresa LIKE 'data_criacao'");
if ($result->num_rows > 0) {
    $empresa_data = $conexao->query("SELECT data_criacao FROM empresa WHERE id_empresa = '$id_empresa'")->fetch_assoc();
    if (!empty($empresa_data['data_criacao'])) {
        $data = new DateTime($empresa_data['data_criacao']);
        $data_criacao = $data->format('d/m/Y');
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Perfil da Empresa - OpinaSHOP</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
:root {
    --roxo: #6a3bbf;
    --roxo-claro: #9774dd;
    --verde: #7ed957;
    --verde-claro: #CBFF8C;
    --preto: #1E1E1E;
    --cinza-escuro: #2A2A2A;
    --cinza: #555;
    --texto-cinza: #C8C8C8;
    --branco: #FFFFFF;
}

* { 
    box-sizing: border-box; 
    margin: 0; 
    padding: 0; 
}

body {
    background: var(--roxo-claro);
    font-family: 'Inter', sans-serif;
    color: var(--branco);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

/* CONTAINER COMPACTO */
.container {
    background: var(--preto);
    width: 800px;
    padding: 30px 40px;
    border-radius: 20px;
    box-shadow: 0 0 25px rgba(0,0,0,0.25);
    margin-top: 40px;
}

/* MENU SIMPLES */
.nav-simples {
    display: flex;
    gap: 15px;
    margin-bottom: 30px;
    justify-content: center;
}

.nav-simples a {
    color: var(--texto-cinza);
    text-decoration: none;
    font-size: 14px;
    padding: 8px 15px;
    border-radius: 20px;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s;
}

.nav-simples a.active {
    color: var(--verde);
    background: rgba(106, 59, 191, 0.15);
}

.nav-simples a:hover {
    background: rgba(106, 59, 191, 0.1);
    color: var(--branco);
}

/* LAYOUT HORIZONTAL COMPACTO */
.perfil-horizontal {
    display: flex;
    gap: 40px;
    align-items: center;
}

/* FOTO LADO ESQUERDO */
.foto-lado {
    flex: 0 0 150px;
    text-align: center;
}

.foto-perfil {
    width: 140px;
    height: 140px;
    border-radius: 12px;
    object-fit: cover;
    border: 2px solid var(--roxo);
    background: var(--cinza-escuro);
    margin-bottom: 10px;
}

.foto-placeholder {
    width: 140px;
    height: 140px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--roxo), var(--roxo-claro));
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--branco);
    font-size: 40px;
    font-weight: bold;
    border: 2px solid var(--roxo);
    margin-bottom: 10px;
}

.id-badge {
    font-size: 12px;
    color: var(--roxo);
    text-align: center;
    background: rgba(106, 59, 191, 0.15);
    padding: 4px 10px;
    border-radius: 10px;
    display: inline-block;
}

/* INFORMAÇÕES LADO DIREITO */
.info-lado {
    flex: 1;
}

.titulo {
    font-size: 24px;
    font-weight: 600;
    margin-bottom: 20px;
    color: var(--verde);
}

/* LINHAS DE DADOS SIMPLES */
.linha-dado {
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid rgba(106, 59, 191, 0.2);
}

.linha-dado label {
    display: block;
    font-size: 12px;
    color: var(--texto-cinza);
    margin-bottom: 4px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.linha-dado .valor {
    font-size: 16px;
    color: var(--branco);
    font-weight: 500;
}

.classificacao {
    color: #FFD700;
    font-size: 18px;
}

.classificacao .valor {
    color: #FFD700;
}

.linha-dupla {
    display: flex;
    gap: 30px;
    margin-bottom: 15px;
}

.linha-dupla .linha-dado {
    flex: 1;
    margin-bottom: 0;
}

/* BOTÕES COMPACTOS */
.botoes {
    display: flex;
    gap: 15px;
    margin-top: 25px;
    padding-top: 20px;
    border-top: 1px solid rgba(106, 59, 191, 0.2);
}

.btn {
    padding: 10px 20px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s;
}

.btn-voltar {
    background: var(--cinza-escuro);
    color: var(--branco);
    border: 1px solid var(--cinza);
}

.btn-editar {
    background: var(--verde);
    color: var(--preto);
}

.btn-produtos {
    background: var(--roxo);
    color: var(--branco);
}

.btn:hover {
    opacity: 0.9;
    transform: translateY(-1px);
}

/* RESPONSIVO */
@media (max-width: 850px) {
    .container {
        width: 95%;
        padding: 25px 30px;
        margin-top: 20px;
    }
    
    .perfil-horizontal {
        flex-direction: column;
        gap: 25px;
    }
    
    .foto-lado {
        flex: none;
        text-align: center;
    }
    
    .linha-dupla {
        flex-direction: column;
        gap: 15px;
    }
    
    .nav-simples {
        flex-wrap: wrap;
    }
    
    .titulo {
        text-align: center;
        font-size: 20px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 20px;
    }
    
    .botoes {
        flex-direction: column;
    }
    
    .btn {
        justify-content: center;
    }
    
    .nav-simples a {
        font-size: 12px;
        padding: 6px 12px;
    }
}
</style>
</head>
<body>

<div class="container">
    
    <!-- Menu Compacto -->
    <div class="nav-simples">
        <a href="../paineis/painel_empresa.php" class="nav-tab active"><i class="fas fa-chart-line"></i> Dashboard</a>
        <a href="../pages/cadastroProduto.php">
            <i class="fas fa-plus-circle"></i> Cadastrar Produto
        </a>
        <a href="../pages/verProduto.php">
            <i class="fas fa-box"></i> Meus Produtos
        </a>
        <a href="../pages/perfilEmpresa.php" class="active">
            <i class="fas fa-building"></i> Perfil Empresa
        </a>
        <a href="../logout.php" style="color: #ff6b6b;">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </div>

    <!-- Layout Horizontal -->
    <div class="perfil-horizontal">
        
        <!-- Foto à Esquerda -->
        <div class="foto-lado">
            <?php if (!empty($foto_empresa)): ?>
                <img src="<?= htmlspecialchars($foto_empresa) ?>" 
                     class="foto-perfil" 
                     alt="<?= htmlspecialchars($nome_empresa) ?>">
            <?php else: ?>
                <div class="foto-placeholder">
                    🏢
                </div>
            <?php endif; ?>
            
        </div>
        
        <!-- Informações à Direita -->
        <div class="info-lado">
            <h2 class="titulo">Perfil da Empresa</h2>
            
            <!-- Linhas de dados -->
            <div class="linha-dado">
                <label>Nome da Empresa</label>
                <div class="valor"><?= htmlspecialchars($nome_empresa) ?></div>
            </div>
            
            <div class="linha-dado">
                <label>E-mail</label>
                <div class="valor"><?= htmlspecialchars($email_empresa) ?></div>
            </div>
            
            <div class="linha-dupla">
                <div class="linha-dado">
                    <label>Classificação</label>
                    <div class="valor classificacao">
                        <i class="fas fa-star"></i> <?= htmlspecialchars($classificacao) ?>
                    </div>
                </div>
                
                <?php if (!empty($data_criacao)): ?>
                <div class="linha-dado">
                    <label>Conta criada em</label>
                    <div class="valor">
                        <i class="fas fa-calendar"></i> <?= $data_criacao ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Botões -->
            <div class="botoes">
                <a href="../pages/editarPerfilEmpresa.php" class="btn btn-editar">
                    <i class="fas fa-edit"></i> Editar Perfil
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>

<?php $conexao->close(); ?>