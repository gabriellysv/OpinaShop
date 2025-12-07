<?php
session_start();
require '../processos/conexao.php';

$id_empresa = $_SESSION['id_empresa'] ?? null;
$id_produto = $_GET['id'] ?? null;

if (!$id_empresa) {
    header("Location: ../pages/login_empresa.php");
    exit;
}

// Busca dados do produto
$produto = $conexao->query("SELECT * FROM produto WHERE id_produto = '$id_produto' AND empresa_id = '$id_empresa'")->fetch_assoc();

if (!$produto) {
    header("Location: ../paineis/painel_empresa.php");
    exit;
}

$erro = '';
$mensagemSucesso = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome']);
    $descricao = trim($_POST['descricao']);
    $foto = $produto['foto']; // Mantém foto atual como padrão
    
    // Validação básica
    if (empty($nome)) {
        $erro = "O nome do produto é obrigatório!";
    } elseif (empty($descricao)) {
        $erro = "A descrição é obrigatória!";
    }

    // Se não houver erro, processa o upload da foto
    if (empty($erro) && !empty($_FILES['foto']['name'])) {
        $arquivo = $_FILES['foto'];
        $tamanhoArquivo = $arquivo['size'];
        $tipoArquivo = $arquivo['type'];
        $erroArquivo = $arquivo['error'];

        // Validações de foto
        $extensoesPermitidas = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        $tamanhoMaximo = 5242880; // 5MB

        if ($erroArquivo === 0) {
            if ($tamanhoArquivo <= $tamanhoMaximo) {
                if (in_array($tipoArquivo, $extensoesPermitidas)) {
                    // Lê o arquivo e converte para base64
                    $conteudoFoto = file_get_contents($arquivo['tmp_name']);
                    $fotoBase64 = 'data:' . $tipoArquivo . ';base64,' . base64_encode($conteudoFoto);
                    $foto = $fotoBase64;
                } else {
                    $erro = "Tipo de arquivo inválido. Use JPG, PNG, GIF ou WebP.";
                }
            } else {
                $erro = "Arquivo muito grande. Máximo 5MB.";
            }
        } elseif ($erroArquivo !== 4) { // 4 = nenhum arquivo enviado
            $erro = "Erro no upload do arquivo.";
        }
    }

    // Se não houver erro, atualiza no banco
    if (empty($erro)) {
        $sql = "UPDATE produto SET nome='$nome', descricao='$descricao', foto='$foto' WHERE id_produto='$id_produto' AND empresa_id='$id_empresa'";
        
        if ($conexao->query($sql)) {
            $mensagemSucesso = "Produto atualizado com sucesso!";
            // Atualiza os dados locais
            $produto['nome'] = $nome;
            $produto['descricao'] = $descricao;
            $produto['foto'] = $foto;
            
            // Redireciona após 2 segundos
            header("refresh:2;url=../paineis/painel_empresa.php");
        } else {
            $erro = "Erro ao atualizar o produto: " . $conexao->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Produto - OpinaSHOP</title>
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
    --verde-escuro: #28a745;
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

/* CABEÇALHO */
.header-editar {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid rgba(106, 59, 191, 0.2);
}

.voltar-btn {
    color: var(--texto-cinza);
    text-decoration: none;
    font-size: 18px;
    transition: color 0.2s;
}

.voltar-btn:hover {
    color: var(--branco);
}

.titulo {
    font-size: 24px;
    font-weight: 600;
    color: var(--verde);
    flex: 1;
}

/* MENSAGENS */
.mensagem {
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 25px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
}

.mensagem-erro {
    background: rgba(255, 107, 107, 0.1);
    color: var(--vermelho);
    border-left: 4px solid var(--vermelho);
}

.mensagem-sucesso {
    background: rgba(126, 217, 87, 0.1);
    color: var(--verde);
    border-left: 4px solid var(--verde);
}

/* FORMULÁRIO HORIZONTAL */
.formulario-horizontal {
    display: flex;
    gap: 40px;
    align-items: flex-start;
}

/* FOTO LADO ESQUERDO */
.foto-lado {
    flex: 0 0 200px;
    text-align: center;
}

.foto-preview {
    width: 180px;
    height: 180px;
    border-radius: 12px;
    object-fit: cover;
    border: 2px solid var(--roxo);
    background: var(--cinza-escuro);
    margin-bottom: 15px;
}

.foto-placeholder {
    width: 180px;
    height: 180px;
    border-radius: 12px;
    background: linear-gradient(135deg, var(--verde), var(--roxo));
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--branco);
    font-size: 40px;
    font-weight: bold;
    border: 2px solid var(--roxo);
    margin-bottom: 15px;
}

.upload-btn {
    display: inline-block;
    padding: 10px 20px;
    background: var(--roxo);
    color: var(--branco);
    border-radius: 20px;
    cursor: pointer;
    font-size: 14px;
    font-weight: 500;
    transition: all 0.2s;
    border: none;
    width: 100%;
}

.upload-btn:hover {
    background: var(--roxo-claro);
    transform: translateY(-1px);
}

.upload-btn i {
    margin-right: 8px;
}

#fotoInput {
    display: none;
}

.dica-foto {
    font-size: 12px;
    color: var(--texto-cinza);
    margin-top: 8px;
    display: block;
}

/* FORMULÁRIO LADO DIREITO */
.form-lado {
    flex: 1;
}

.grupo-form {
    margin-bottom: 25px;
}

.grupo-form label {
    display: block;
    font-size: 14px;
    color: var(--texto-cinza);
    margin-bottom: 8px;
    font-weight: 500;
}

.input-estilizado {
    width: 100%;
    padding: 14px 16px;
    background: var(--cinza-escuro);
    border: 1px solid rgba(106, 59, 191, 0.3);
    border-radius: 12px;
    color: var(--branco);
    font-size: 15px;
    transition: all 0.2s;
}

.input-estilizado:focus {
    outline: none;
    border-color: var(--roxo);
    box-shadow: 0 0 0 2px rgba(106, 59, 191, 0.2);
}

.input-estilizado::placeholder {
    color: var(--cinza);
}

.textarea-estilizado {
    width: 100%;
    padding: 14px 16px;
    background: var(--cinza-escuro);
    border: 1px solid rgba(106, 59, 191, 0.3);
    border-radius: 12px;
    color: var(--branco);
    font-size: 15px;
    font-family: 'Inter', sans-serif;
    resize: vertical;
    min-height: 100px;
    transition: all 0.2s;
}

.textarea-estilizado:focus {
    outline: none;
    border-color: var(--roxo);
    box-shadow: 0 0 0 2px rgba(106, 59, 191, 0.2);
}

.dica-campo {
    font-size: 12px;
    color: var(--texto-cinza);
    margin-top: 6px;
    display: block;
}

/* BOTÕES */
.botoes-form {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid rgba(106, 59, 191, 0.2);
}

.btn {
    padding: 12px 24px;
    border-radius: 20px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
    cursor: pointer;
    border: none;
    flex: 1;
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
    
    .formulario-horizontal {
        flex-direction: column;
        gap: 30px;
    }
    
    .foto-lado {
        flex: none;
        text-align: center;
        width: 100%;
    }
    
    .foto-preview,
    .foto-placeholder {
        width: 200px;
        height: 200px;
        margin: 0 auto 15px;
    }
    
    .titulo {
        font-size: 20px;
    }
}

@media (max-width: 480px) {
    .container {
        padding: 20px;
    }
    
    .botoes-form {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
    
    .header-editar {
        flex-direction: column;
        align-items: flex-start;
        gap: 10px;
    }
    
    .voltar-btn {
        order: 2;
    }
    
    .titulo {
        order: 1;
    }
}
</style>
</head>
<body>

<div class="container">
    
    <!-- Cabeçalho -->
    <div class="header-editar">
        <a href="../paineis/painel_empresa.php" class="voltar-btn">
            <i class="fas fa-arrow-left"></i>
        </a>
        <h1 class="titulo">Editar Produto</h1>
    </div>

    <!-- Mensagens -->
    <?php if (!empty($erro)): ?>
        <div class="mensagem mensagem-erro">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($erro) ?>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($mensagemSucesso)): ?>
        <div class="mensagem mensagem-sucesso">
            <i class="fas fa-check-circle"></i>
            <?= htmlspecialchars($mensagemSucesso) ?>
        </div>
    <?php endif; ?>

    <!-- Formulário Horizontal -->
    <form method="POST" enctype="multipart/form-data" class="formulario-horizontal">
        
        <!-- Foto à Esquerda -->
        <div class="foto-lado">
            <div id="fotoPreview">
                <?php if (!empty($produto['foto'])): ?>
                    <img src="data:image/jpeg;base64,<?= $produto['foto'] ?>" 
                         class="foto-preview" 
                         alt="Foto do produto">
                <?php else: ?>
                    <div class="foto-placeholder">
                        📦
                    </div>
                <?php endif; ?>
            </div>
            
            <label class="upload-btn">
                <i class="fas fa-camera"></i> Alterar Imagem
                <input type="file" name="foto" accept="image/*" id="fotoInput">
            </label>
            <span class="dica-foto">JPG, PNG, GIF ou WebP (max 5MB)</span>
        </div>
        
        <!-- Formulário à Direita -->
        <div class="form-lado">
            <div class="grupo-form">
                <label for="nome">
                    <i class="fas fa-box"></i> Nome do Produto
                </label>
                <input type="text" 
                       id="nome" 
                       name="nome" 
                       class="input-estilizado" 
                       value="<?= htmlspecialchars($produto['nome']) ?>" 
                       required
                       placeholder="Digite o nome do produto">
                <span class="dica-campo">Nome que aparecerá para os clientes</span>
            </div>
            
            <div class="grupo-form">
                <label for="descricao">
                    <i class="fas fa-align-left"></i> Descrição
                </label>
                <textarea id="descricao" 
                          name="descricao" 
                          class="textarea-estilizado" 
                          required
                          placeholder="Descreva seu produto..."><?= htmlspecialchars($produto['descricao']) ?></textarea>
                <span class="dica-campo">Descreva as características e benefícios do produto</span>
            </div>
            
            <!-- Botões -->
            <div class="botoes-form">
                <a href="../paineis/painel_empresa.php" class="btn btn-cancelar">
                    <i class="fas fa-times"></i> Cancelar
                </a>
                <button type="submit" class="btn btn-salvar">
                    <i class="fas fa-save"></i> Salvar Alterações
                </button>
            </div>
        </div>
    </form>
</div>

<script>
// Preview da imagem
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            const preview = document.getElementById('fotoPreview');
            preview.innerHTML = `<img src="${event.target.result}" class="foto-preview" alt="Nova foto do produto">`;
        };
        reader.readAsDataURL(file);
    }
});

// Validação de formulário
document.querySelector('form').addEventListener('submit', function(e) {
    const nome = document.getElementById('nome').value.trim();
    const descricao = document.getElementById('descricao').value.trim();
    
    if (!nome) {
        e.preventDefault();
        alert('O nome do produto é obrigatório!');
        document.getElementById('nome').focus();
        return false;
    }
    
    if (!descricao) {
        e.preventDefault();
        alert('A descrição é obrigatória!');
        document.getElementById('descricao').focus();
        return false;
    }
    
    if (descricao.length > 250) {
        e.preventDefault();
        alert('A descrição não pode ter mais de 250 caracteres!');
        document.getElementById('descricao').focus();
        return false;
    }
    
    return true;
});

// Contador de caracteres para descrição
const descricaoInput = document.getElementById('descricao');
const charCount = document.createElement('div');
charCount.className = 'dica-campo';
charCount.style.marginTop = '5px';
charCount.innerHTML = `${descricaoInput.value.length}/250 caracteres`;
descricaoInput.parentNode.insertBefore(charCount, descricaoInput.nextSibling);

descricaoInput.addEventListener('input', function() {
    charCount.innerHTML = `${this.value.length}/250 caracteres`;
    if (this.value.length > 240) {
        charCount.style.color = 'var(--vermelho)';
    } else if (this.value.length > 200) {
        charCount.style.color = 'var(--laranja)';
    } else {
        charCount.style.color = 'var(--texto-cinza)';
    }
});
</script>

</body>
</html>

<?php $conexao->close(); ?>