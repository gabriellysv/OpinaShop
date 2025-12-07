<?php
session_start();
require '../processos/conexao.php';

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Cadastro de Empresa - OpinaSHOP</title>
<style>
/* ======================= GERAL ======================= */
body {
    background: #915ee1;
    color: white;
    font-family: "Inter", sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
    padding: 20px;
}

/* Card central */
.container {
    background: #1E1E1E;
    width: 650px;
    min-height: 450px;
    padding: 40px;
    border-radius: 25px;
    box-shadow: 0 0 25px rgba(0,0,0,0.25);
    display: flex;
    flex-direction: column;
}

/* Títulos */
h1 {
    font-size: 28px;
    margin-bottom: 5px;
    margin-top: 0;
}

.form-subtitle {
    margin-bottom: 25px;
    opacity: .7;
    font-size: 14px;
}

/* ======================= PROGRESS BAR ======================= */
.progress-container {
    width: 100%;
    margin-bottom: 40px;
}

.progress-bar {
    width: 100%;
    display: flex;
    justify-content: space-between;
    position: relative;
    margin: 0 auto;
    box-sizing: border-box;
}

.progress-line {
    position: absolute;
    top: 15px;
    left: 0;
    right: 0;
    height: 3px;
    background: #555;
    border-radius: 3px;
    z-index: 1;
}

.progress-line-fill {
    position: absolute;
    top: 15px;
    left: 0;
    height: 3px;
    background: #CBFF8C;
    border-radius: 3px;
    z-index: 2;
    transition: width .4s ease;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    z-index: 3;
    position: relative;
    width: 33.33%;
}

.step-circle {
    width: 34px;
    height: 34px;
    border-radius: 50%;
    background: #555;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #888;
    font-weight: bold;
    z-index: 3;
}

.step.active .step-circle,
.step.completed .step-circle {
    background: #CBFF8C;
    color: #1E1E1E;
}

.step-label {
    margin-top: 8px;
    font-size: 12px;
    opacity: .7;
    text-align: center;
    width: 100%;
}

.step.active .step-label,
.step.completed .step-label {
    opacity: 1;
    color: #CBFF8C;
    font-weight: bold;
}

/* ======================= FORM ======================= */
.form-content {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.form-horizontal {
    display: flex;
    gap: 20px;
    width: 100%;
    flex: 1;
}

.form-full, .form-left, .form-right {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.input-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 20px;
}

.input-group label {
    margin-bottom: 8px;
    color: #C8C8C8;
    font-size: 14px;
    font-weight: 500;
}

.input-group input,
.input-group select {
    background: #1E1E1E;
    border: 1px solid #3A3A3A;
    border-radius: 10px;
    padding: 14px;
    color: white;
    font-size: 15px;
    width: 100%;
    box-sizing: border-box;
    transition: border 0.2s;
}

.input-group input:focus,
.input-group select:focus {
    border-color: #CBFF8C;
    outline: none;
}

.input-group select option {
    background: #1E1E1E;
    color: white;
    padding: 10px;
}

/* BOTÕES */
.buttons-container {
    display: flex;
    gap: 15px;
    margin-top: 30px;
    padding-top: 20px;
    border-top: 1px solid #3A3A3A;
}

.btn {
    padding: 14px 22px;
    font-size: 16px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: 600;
    min-width: 120px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
}

.btn-secondary {
    background: transparent;
    color: #C8C8C8;
    border: 1px solid #3A3A3A;
}

.btn-secondary:hover {
    background: rgba(255,255,255,0.05);
}

.btn-primary {
    background: #CBFF8C;
    color: black;
    flex: 1;
}

.btn-primary:hover {
    background: #b3ff6e;
}

/* ERROS E MENSAGENS */
.erro {
    margin-top: 10px;
    color: #ff6b6b;
    font-size: 14px;
    padding: 12px;
    background: rgba(255,107,107,0.1);
    border-radius: 8px;
    border-left: 4px solid #ff6b6b;
}

.mensagem-info {
    margin-top: 10px;
    color: #CBFF8C;
    font-size: 14px;
    padding: 12px;
    background: rgba(203,255,140,0.1);
    border-radius: 8px;
    border-left: 4px solid #CBFF8C;
}

/* RESPONSIVO */
@media (max-width: 700px) {
    .container {
        width: 95%;
        padding: 30px 25px;
        min-height: 400px;
    }
    
    .form-horizontal {
        flex-direction: column;
        gap: 0;
    }
    
    .buttons-container {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
    }
}

@media (max-width: 480px) {
    h1 {
        font-size: 24px;
    }
    
    .container {
        padding: 25px 20px;
    }
    
    .step-label {
        font-size: 10px;
    }
}
</style>
</head>
<body>

<div class="container">

<?php
/* ==========================================================
                    PROCESSAMENTO PHP
========================================================== */

$erro = '';
$mensagem = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* =================== ETAPA 1 =================== */
    if ($_POST["etapa"] == "1") {
        $nome = trim($_POST["nome"]);
        $classificacao = $_POST["classificacao"];

        if (empty($nome)) {
            $erro = "O nome da empresa é obrigatório!";
        } elseif (empty($classificacao)) {
            $erro = "Selecione uma classificação!";
        } else {
            $_SESSION["empresa_etapa1"] = [
                "nome" => $nome,
                "classificacao" => $classificacao
            ];
        }
    }

    /* =================== ETAPA 2 =================== */
    if ($_POST["etapa"] == "2") {
        $email = trim($_POST["email"]);
        $senha = $_POST["senha"];
        $confirmar = $_POST["confirmarSenha"];

        // Verificar se email já existe
        $checkEmail = $conexao->query("SELECT id_empresa FROM empresa WHERE email = '$email'");
        if ($checkEmail->num_rows > 0) {
            $erro = "Este email já está cadastrado!";
        } elseif ($senha !== $confirmar) {
            $erro = "As senhas não coincidem!";
        } elseif (strlen($senha) < 6) {
            $erro = "A senha deve ter no mínimo 6 caracteres!";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erro = "Email inválido!";
        }

        if (empty($erro)) {
            $_SESSION["empresa_etapa2"] = [
                "email" => $email,
                "senha" => md5($senha)
            ];
        } else {
            $voltarEtapa2 = true;
        }
    }

    /* =================== ETAPA 3 =================== */
    if ($_POST["etapa"] == "3") {
        // Finalizar cadastro
        if (isset($_SESSION["empresa_etapa1"]) && isset($_SESSION["empresa_etapa2"])) {
            $a = $_SESSION["empresa_etapa1"];
            $b = $_SESSION["empresa_etapa2"];

            $sql = "INSERT INTO empresa (nome, email, senha, classificacao)
                    VALUES ('{$a['nome']}', '{$b['email']}', '{$b['senha']}', '{$a['classificacao']}')";

            if ($conexao->query($sql)) {
                // Limpar sessão
                unset($_SESSION["empresa_etapa1"]);
                unset($_SESSION["empresa_etapa2"]);
                
                // Mensagem de sucesso
                $_SESSION['msg'] = "Empresa cadastrada com sucesso! Faça login para acessar o painel.";
                echo "<script>window.location.href='../login.php';</script>";
                exit;
            } else {
                $erro = "Erro ao cadastrar empresa: " . $conexao->error;
                $voltarEtapa3 = true;
            }
        }
    }
}

/* ==========================================================
                    EXIBIR ETAPAS
========================================================== */

/* ======================== ETAPA 1 ======================== */
if (!isset($_SESSION["empresa_etapa1"])) {
?>
    <div class="progress-container">
        <div class="progress-bar">
            <div class="progress-line"></div>
            <div class="progress-line-fill" style="width: 0%"></div>

            <div class="step active">
                <div class="step-circle">1</div>
                <div class="step-label">Informações<br>da Empresa</div>
            </div>

            <div class="step"><div class="step-circle">2</div><div class="step-label">Acesso<br>e Segurança</div></div>
            <div class="step"><div class="step-circle">3</div><div class="step-label">Finalizar<br>Cadastro</div></div>
        </div>
    </div>

    <div class="form-content">
        <h1>Cadastro de Empresa</h1>
        <p class="form-subtitle">Informe os dados básicos da sua empresa</p>

        <form method="POST">
            <div class="form-horizontal">
                <div class="form-full">
                    <div class="input-group">
                        <label>Nome da Empresa *</label>
                        <input type="text" name="nome" required 
                               value="<?= isset($_POST['nome']) ? htmlspecialchars($_POST['nome']) : '' ?>"
                               placeholder="">
                    </div>

                    <div class="input-group">
                        <label>Classificação da Empresa *</label>
                        <select name="classificacao" required>
                            <option value="">Selecione uma opção</option>
                            <option value="Cosméticos" <?= isset($_POST['classificacao']) && $_POST['classificacao'] === 'Cosméticos' ? 'selected' : '' ?>>Cosméticos</option>
                            <option value="Tecnologia" <?= isset($_POST['classificacao']) && $_POST['classificacao'] === 'Tecnologia' ? 'selected' : '' ?>>Tecnologia</option>
                            <option value="Alimentos" <?= isset($_POST['classificacao']) && $_POST['classificacao'] === 'Alimentos' ? 'selected' : '' ?>>Alimentos</option>
                            <option value="Vestuário" <?= isset($_POST['classificacao']) && $_POST['classificacao'] === 'Vestuário' ? 'selected' : '' ?>>Vestuário</option>
                            <option value="Outros..." <?= isset($_POST['classificacao']) && $_POST['classificacao'] === 'Outros...' ? 'selected' : '' ?>>Outros...</option>
                        </select>
                    </div>
                </div>
            </div>

            <?php if (!empty($erro)) echo "<div class='erro'>$erro</div>"; ?>

            <div class="buttons-container">
                <button type="submit" name="etapa" value="1" class="btn btn-primary">
                    Continuar <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>

<?php
exit;
}

/* ======================== ETAPA 2 ======================== */
if (!isset($_SESSION["empresa_etapa2"]) || isset($voltarEtapa2)) {

$dados = $_SESSION["empresa_etapa1"];
?>
    <div class="progress-container">
        <div class="progress-bar">
            <div class="progress-line"></div>
            <div class="progress-line-fill" style="width: 33%"></div>

            <div class="step completed"><div class="step-circle">✓</div><div class="step-label">Informações<br>da Empresa</div></div>
            <div class="step active"><div class="step-circle">2</div><div class="step-label">Acesso<br>e Segurança</div></div>
            <div class="step"><div class="step-circle">3</div><div class="step-label">Finalizar<br>Cadastro</div></div>
        </div>
    </div>

    <div class="form-content">
        <h1>Dados de Acesso</h1>
        <p class="form-subtitle">Informe email e senha para acessar o sistema</p>

        <form method="POST">
            <div class="form-horizontal">
                <div class="form-full">
                    <div class="input-group">
                        <label>Email Corporativo *</label>
                        <input type="email" name="email" required 
                               value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
                               placeholder="">
                    </div>
                </div>
            </div>

            <div class="form-horizontal">
                <div class="form-left">
                    <div class="input-group">
                        <label>Senha *</label>
                        <input type="password" name="senha" required 
                               placeholder="">
                    </div>
                </div>

                <div class="form-right">
                    <div class="input-group">
                        <label>Confirmar Senha *</label>
                        <input type="password" name="confirmarSenha" required 
                               placeholder="">
                    </div>
                </div>
            </div>

            <?php if (!empty($erro)) echo "<div class='erro'>$erro</div>"; ?>
            
            <div class="mensagem-info">
                <i class="fas fa-info-circle"></i> 
                Empresa: <strong><?= htmlspecialchars($dados['nome']) ?></strong> | 
                Classificação: <strong><?= htmlspecialchars($dados['classificacao']) ?></strong>
            </div>

            <div class="buttons-container">
                <button type="submit" name="etapa" value="2" class="btn btn-primary">
                    Continuar <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>

<?php
exit;
}

/* ======================== ETAPA 3 ======================== */
if (!isset($voltarEtapa3)) {
    $etapa1 = $_SESSION["empresa_etapa1"];
    $etapa2 = $_SESSION["empresa_etapa2"];
?>
    <div class="progress-container">
        <div class="progress-bar">
            <div class="progress-line"></div>
            <div class="progress-line-fill" style="width: 66%"></div>

            <div class="step completed"><div class="step-circle">✓</div><div class="step-label">Informações<br>da Empresa</div></div>
            <div class="step completed"><div class="step-circle">✓</div><div class="step-label">Acesso<br>e Segurança</div></div>
            <div class="step active"><div class="step-circle">3</div><div class="step-label">Finalizar<br>Cadastro</div></div>
        </div>
    </div>

    <div class="form-content">
        <h1>Confirmação</h1>
        <p class="form-subtitle">Revise os dados e finalize o cadastro</p>

        <form method="POST">
            <div class="mensagem-info" style="margin-bottom: 20px;">
                <h3 style="margin-top: 0; color: #CBFF8C;">Resumo do Cadastro</h3>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <div><strong>Nome da Empresa:</strong> <?= htmlspecialchars($etapa1['nome']) ?></div>
                    <div><strong>Classificação:</strong> <?= htmlspecialchars($etapa1['classificacao']) ?></div>
                    <div><strong>Email:</strong> <?= htmlspecialchars($etapa2['email']) ?></div>
                    <div><strong>Acesso:</strong> Senha configurada ✓</div>
                </div>
            </div>

            <?php if (!empty($erro)) echo "<div class='erro'>$erro</div>"; ?>
            
            <div class="mensagem-info">
                <i class="fas fa-lightbulb"></i> 
                Após o cadastro, você poderá acessar o painel da empresa para cadastrar produtos e gerenciar avaliações.
            </div>

            <div class="buttons-container">
                <button type="submit" name="etapa" value="3" class="btn btn-primary">
                    <i class="fas fa-check"></i> Finalizar Cadastro
                </button>
            </div>
        </form>
    </div>
<?php
} else {
    // Se houver erro na etapa 3
?>
    <div class="progress-container">
        <div class="progress-bar">
            <div class="progress-line"></div>
            <div class="progress-line-fill" style="width: 66%"></div>

            <div class="step completed"><div class="step-circle">✓</div><div class="step-label">Informações<br>da Empresa</div></div>
            <div class="step completed"><div class="step-circle">✓</div><div class="step-label">Acesso<br>e Segurança</div></div>
            <div class="step active"><div class="step-circle">3</div><div class="step-label">Finalizar<br>Cadastro</div></div>
        </div>
    </div>

    <div class="form-content">
        <h1>Confirmação</h1>
        <p class="form-subtitle">Revise os dados e finalize o cadastro</p>

        <div class="erro">
            <i class="fas fa-exclamation-triangle"></i> <?= $erro ?>
        </div>

        <div class="mensagem-info" style="margin-bottom: 20px;">
            <h3 style="margin-top: 0; color: #CBFF8C;">Resumo do Cadastro</h3>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <div><strong>Nome da Empresa:</strong> <?= htmlspecialchars($etapa1['nome']) ?></div>
                <div><strong>Classificação:</strong> <?= htmlspecialchars($etapa1['classificacao']) ?></div>
                <div><strong>Email:</strong> <?= htmlspecialchars($etapa2['email']) ?></div>
            </div>
        </div>

        <div class="buttons-container">
            <button type="submit" onclick="window.location.reload()" class="btn btn-primary">
                <i class="fas fa-redo"></i> Tentar Novamente
            </button>
        </div>
    </div>
<?php
}
?>

</div>

<!-- Font Awesome Icons -->
<script src="https://kit.fontawesome.com/your-kit-code.js" crossorigin="anonymous"></script>
</body>
</html>