<?php
session_start();
require '../processos/conexao.php';

$id_cliente = $_SESSION['id_cliente'];

$cliente = $conexao->query("SELECT * FROM cliente WHERE id_cliente = '$id_cliente'")->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Meu Perfil - OpinaSHOP</title>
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
}

.nav-simples a.active {
    color: var(--verde);
    background: rgba(106, 59, 191, 0.15);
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
        <a href="../paineis/painel_cliente.php">
            <i class="fas fa-star"></i> Avaliações
        </a>
        <a href="../pages/perfilCliente.php" class="active">
            <i class="fas fa-user"></i> Perfil
        </a>
        <a href="../pages/verAvaliacoes.php">
            <i class="fas fa-list"></i> Minhas avaliações
        </a>
        <a href="../logout.php" style="color: #ff6b6b;">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </div>

    <!-- Layout Horizontal -->
    <div class="perfil-horizontal">
        
        <!-- Foto à Esquerda -->
        <div class="foto-lado">
            <?php if (!empty($cliente['foto'])): ?>
                <img src="data:image/jpeg;base64,<?= base64_encode($cliente['foto']) ?>" 
                     class="foto-perfil" 
                     alt="Foto">
            <?php else: ?>
                <div class="foto-placeholder">
                    <?= strtoupper(substr($cliente['nome'], 0, 1)) ?>
                </div>
            <?php endif; ?>
            </div>
        </div>
        
        <!-- Informações à Direita -->
        <div class="info-lado">
            <h2 class="titulo">Informações do Perfil</h2>
            
            <!-- Linhas de dados -->
            <div class="linha-dupla">
                <div class="linha-dado">
                    <label>Nome</label>
                    <div class="valor"><?= htmlspecialchars($cliente['nome']) ?></div>
                </div>
                
                <div class="linha-dado">
                    <label>Sobrenome</label>
                    <div class="valor"><?= htmlspecialchars($cliente['sobrenome']) ?></div>
                </div>
            </div>
            
            <div class="linha-dado">
                <label>Nome de Usuário</label>
                <div class="valor">@<?= htmlspecialchars($cliente['user']) ?></div>
            </div>
            
            <div class="linha-dado">
                <label>E-mail</label>
                <div class="valor"><?= htmlspecialchars($cliente['email_cliente']) ?></div>
            </div>
            
            <div class="linha-dupla">
                <div class="linha-dado">
                    <label>Gênero</label>
                    <div class="valor">
                        <?php if ($cliente['genero'] == 'F'): ?>
                            <i class="fas fa-venus"></i> Feminino
                        <?php elseif ($cliente['genero'] == 'M'): ?>
                            <i class="fas fa-mars"></i> Masculino
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (!empty($cliente['data_criacao'])): ?>
                <div class="linha-dado">
                    <label>Conta criada em</label>
                    <div class="valor">
                        <?php 
                        $data = new DateTime($cliente['data_criacao']);
                        echo $data->format('d/m/Y');
                        ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            
            <!-- Botões -->
            <div class="botoes">
                <a href="../paineis/painel_cliente.php" class="btn btn-voltar">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
                <a href="../pages/editarPerfil.php" class="btn btn-editar">
                    <i class="fas fa-edit"></i> Editar Perfil
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>