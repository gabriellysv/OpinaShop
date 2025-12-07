<?php
session_start();
require '../processos/conexao.php';

$id_cliente = $_SESSION['id_cliente'];
$cliente = $conexao->query("SELECT * FROM cliente WHERE id_cliente = '$id_cliente'")->fetch_assoc();

$erro = '';
$sucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $conexao->real_escape_string($_POST['nome']);
    $sobrenome = $conexao->real_escape_string($_POST['sobrenome']);
    $user = $conexao->real_escape_string($_POST['user']);
    $genero = $conexao->real_escape_string($_POST['genero']);

    // Verificar se o username já existe (excluindo o próprio usuário)
    $check = $conexao->query("SELECT id_cliente FROM cliente WHERE user = '$user' AND id_cliente != '$id_cliente'");
    if ($check->num_rows > 0) {
        $erro = "Este nome de usuário já está em uso!";
    } else {
        // Upload da foto
        $sql_foto = "";
        if (!empty($_FILES['foto']['tmp_name']) && $_FILES['foto']['error'] == 0) {
            $foto_tmp = $_FILES['foto']['tmp_name'];
            $check_image = getimagesize($foto_tmp);
            if ($check_image !== false && $_FILES['foto']['size'] <= 5 * 1024 * 1024) {
                $foto_data = file_get_contents($foto_tmp);
                $foto_data = $conexao->real_escape_string($foto_data);
                $sql_foto = ", foto='$foto_data'";
            } elseif ($_FILES['foto']['size'] > 5 * 1024 * 1024) {
                $erro = "A imagem deve ter no máximo 5MB!";
            } else {
                $erro = "O arquivo deve ser uma imagem válida!";
            }
        }

        if (empty($erro)) {
            $sql = "UPDATE cliente SET nome='$nome', sobrenome='$sobrenome', user='$user', genero='$genero' $sql_foto WHERE id_cliente='$id_cliente'";
            if ($conexao->query($sql)) {
                $sucesso = "Perfil atualizado com sucesso!";
                $cliente['nome'] = $nome;
                $cliente['sobrenome'] = $sobrenome;
                $cliente['user'] = $user;
                $cliente['genero'] = $genero;
            } else {
                $erro = "Erro ao atualizar perfil.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Perfil - OpinaSHOP</title>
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
    --vermelho: #ff6b6b;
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
    align-items: flex-start;
}

/* FOTO LADO ESQUERDO */
.foto-lado {
;
    text-align: center;
}

.foto-perfil {
    width: 140px;
    height: 140px;
    border-radius: 12px;
    object-fit: cover;
    border: 2px solid var(--roxo);
    background: var(--cinza-escuro);
    cursor: pointer;
    transition: transform 0.2s;
}

.foto-perfil:hover {
    transform: scale(1.05);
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
    cursor: pointer;
}

#fotoInput {
    display: none;
}

.foto-container {
    position: relative;
    display: inline-block;
}

.alterar-overlay {
    position: absolute;
    bottom: 0;
    right: 0;
    background: var(--roxo);
    color: var(--branco);
    padding: 6px 10px;
    border-radius: 10px 0 12px 0;
    font-size: 11px;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 4px;
    border: 2px solid var(--roxo);
    border-bottom: none;
    border-right: none;
}

.alterar-overlay:hover {
    background: var(--roxo-claro);
}

.id-badge {
    font-size: 12px;
    color: var(--roxo);
    text-align: center;
    background: rgba(106, 59, 191, 0.15);
    padding: 4px 10px;
    border-radius: 10px;
    display: inline-block;
    margin-top: 8px;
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

/* LINHAS DE DADOS SIMPLES (AGORA EDITÁVEIS) */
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

/* Campos editáveis */
.linha-dado input,
.linha-dado select {
    width: 100%;
    background: transparent;
    border: none;
    color: var(--branco);
    font-size: 16px;
    font-weight: 500;
    font-family: 'Inter', sans-serif;
    outline: none;
    padding: 0;
    margin: 0;
}

.linha-dado input {
    border-bottom: 1px solid var(--roxo);
    padding-bottom: 2px;
}

.linha-dado input:focus {
    border-bottom-color: var(--verde);
}

.linha-dado select {
    background: var(--preto);
    padding: 4px 0;
    cursor: pointer;
}

.linha-dado select option {
    background: var(--preto);
    color: var(--branco);
    padding: 8px;
}

/* Campos não editáveis */
.valor {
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

/* MENSAGENS */
.mensagem {
    padding: 10px 15px;
    border-radius: 8px;
    margin-bottom: 20px;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.mensagem.erro {
    background: rgba(255, 107, 107, 0.15);
    color: var(--vermelho);
    border-left: 3px solid var(--vermelho);
}

.mensagem.sucesso {
    background: rgba(126, 217, 87, 0.15);
    color: var(--verde);
    border-left: 3px solid var(--verde);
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
    cursor: pointer;
    border: none;
    font-family: 'Inter', sans-serif;
}

.btn-cancelar {
    background: var(--cinza-escuro);
    color: var(--branco);
    border: 1px solid var(--cinza);
}

.btn-salvar {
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
        <a href="../pages/perfilCliente.php">
            <i class="fas fa-user"></i> Perfil
        </a>
        <a href="../pages/verAvaliacoes.php">
            <i class="fas fa-list"></i> Minhas avaliações
        </a>
        <a href="../logout.php" style="color: var(--vermelho);">
            <i class="fas fa-sign-out-alt"></i> Sair
        </a>
    </div>

    <!-- Mensagens -->
    <?php if (!empty($erro)): ?>
        <div class="mensagem erro">
            <i class="fas fa-exclamation-circle"></i>
            <?= $erro ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($sucesso)): ?>
        <div class="mensagem sucesso">
            <i class="fas fa-check-circle"></i>
            <?= $sucesso ?>
        </div>
    <?php endif; ?>

    <!-- Formulário -->
    <form method="POST" enctype="multipart/form-data">
        <div class="perfil-horizontal">
            
            <!-- Foto à Esquerda -->
            <div class="foto-lado">
                <input type="file" name="foto" id="fotoInput" accept="image/*">
                
                <div class="foto-container">
                    <?php if (!empty($cliente['foto'])): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($cliente['foto']) ?>" 
                             class="foto-perfil" 
                             alt="Foto"
                             onclick="document.getElementById('fotoInput').click()">
                    <?php else: ?>
                        <div class="foto-placeholder" onclick="document.getElementById('fotoInput').click()">
                            <?= strtoupper(substr($cliente['nome'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="alterar-overlay" onclick="document.getElementById('fotoInput').click()">
                        <i class="fas fa-camera"></i> Alterar
                    </div>
                </div>
                
                </div>
            </div>
            
            <!-- Informações à Direita -->
            <div class="info-lado">
                <h2 class="titulo">Editar Perfil</h2>
                
                <!-- Linhas de dados -->
                <div class="linha-dupla">
                    <div class="linha-dado">
                        <label>Nome</label>
                        <input type="text" 
                               name="nome" 
                               value="<?= htmlspecialchars($cliente['nome']) ?>" 
                               required>
                    </div>
                    
                    <div class="linha-dado">
                        <label>Sobrenome</label>
                        <input type="text" 
                               name="sobrenome" 
                               value="<?= htmlspecialchars($cliente['sobrenome']) ?>" 
                               required>
                    </div>
                </div>
                
                <div class="linha-dado">
                    <label>Nome de Usuário</label>
                    <input type="text" 
                           name="user" 
                           value="<?= htmlspecialchars($cliente['user']) ?>" 
                           required>
                </div>
                
                <div class="linha-dado">
                    <label>E-mail</label>
                    <div class="valor"><?= htmlspecialchars($cliente['email_cliente']) ?></div>
                </div>
                
                <div class="linha-dupla">
                    <div class="linha-dado">
                        <label>Gênero</label>
                        <select name="genero">
                            <option value="M" <?= $cliente['genero']=='M'?'selected':'' ?>>Masculino</option>
                            <option value="F" <?= $cliente['genero']=='F'?'selected':'' ?>>Feminino</option>
            
                        </select>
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
                    <a href="../pages/perfilCliente.php" class="btn btn-cancelar">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                    <button type="submit" class="btn btn-salvar">
                        <i class="fas fa-save"></i> Salvar
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
// Preview da imagem
document.getElementById('fotoInput').addEventListener('change', function(e) {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        const fotoElement = document.querySelector('.foto-perfil') || document.querySelector('.foto-placeholder');
        
        reader.onload = function(e) {
            if (fotoElement.tagName === 'IMG') {
                fotoElement.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.className = 'foto-perfil';
                img.src = e.target.result;
                img.alt = 'Foto';
                img.onclick = function() {
                    document.getElementById('fotoInput').click();
                };
                
                const container = fotoElement.parentElement.parentElement;
                const overlay = container.querySelector('.alterar-overlay');
                container.insertBefore(img, fotoElement);
                fotoElement.remove();
                img.parentNode.insertBefore(overlay, img.nextSibling);
            }
        }
        
        reader.readAsDataURL(this.files[0]);
    }
});

// Validação
document.querySelector('form').addEventListener('submit', function(e) {
    const userInput = document.querySelector('input[name="user"]');
    const userValue = userInput.value.trim();
    
    if (!/^[a-zA-Z0-9_]+$/.test(userValue)) {
        e.preventDefault();
        alert('O nome de usuário só pode conter letras, números e underscore (_)');
        userInput.focus();
        return;
    }
    
    if (userValue.length < 3) {
        e.preventDefault();
        alert('O nome de usuário deve ter pelo menos 3 caracteres');
        userInput.focus();
        return;
    }
});
</script>

</body>
</html>