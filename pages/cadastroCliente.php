<?php
session_start();
require '../processos/conexao.php';

header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Cadastro - OpinaSHOP</title>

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
    height: 100vh;
}

/* Card central - TAMANHO FIXO */
.container {
    background: #1E1E1E;
    width: 650px;
    min-height: 450px; /* Altura mínima fixa */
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
}

/* ======================= PROGRESS BAR CORRIGIDA ======================= */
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
    width: 100%; /* Cada step ocupa 1/3 da largura */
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
    flex: 1; /* Ocupa o espaço restante */
    display: flex;
    flex-direction: column;
}

.form-horizontal {
    display: flex;
    gap: 20px;
    width: 100%;
    flex: 1;
}

.form-left, .form-right {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.input-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 15px;
}

.input-group label {
    margin-bottom: 6px;
    color: #C8C8C8;
}

.input-group input {
    background: #1E1E1E;
    border: 1px solid #3A3A3A;
    border-radius: 10px;
    padding: 12px;
    color: white;
    font-size: 15px;
    width: 100%;
    box-sizing: border-box;
}

/* BOTÕES */
button {
    background: #CBFF8C;
    border: none;
    padding: 14px 22px;
    font-size: 16px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    color: black;
    min-width: 120px;
    margin-top: 25px;
}

.erro {
    margin-top: 10px;
    color: #ff3b3b;
    font-size: 14px;
}

.back-link {
    margin-top: 15px;
    opacity: .7;
}
.back-link a {
    color: #CBFF8C;
}
</style>
</head>

<body>

<div class="container">

<?php
/* ==========================================================
                    PROCESSAMENTO PHP
========================================================== */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* =================== ETAPA 1 =================== */
    if ($_POST["etapa"] == "1") {

        $nome = $_POST["nome"];
        $sobrenome = $_POST["sobrenome"];

        $_SESSION["etapa1"] = [
            "nome" => $nome,
            "sobrenome" => $sobrenome
        ];
    }

    /* =================== ETAPA 2 =================== */
    if ($_POST["etapa"] == "2") {

        $email = $_POST["email"];
        $senha = $_POST["senha"];
        $confirmar = $_POST["confirmarSenha"];

        if ($senha !== $confirmar) {
            $erro = "As senhas não coincidem!";
        } elseif (strlen($senha) < 6) {
            $erro = "A senha deve ter no mínimo 6 caracteres!";
        }

        if (!empty($erro)) {
            $voltarEtapa2 = true;
        } else {
            $_SESSION["etapa2"] = [
                "email" => $email,
                "senha" => md5($senha)
            ];
        }
    }

    /* =================== ETAPA 3 =================== */
    if ($_POST["etapa"] == "3") {

        $user = $_POST["user"];

        // verificar user já existe
        $check = $conexao->query("SELECT id_cliente FROM cliente WHERE user = '$user'");
        if ($check->num_rows > 0) {
            $erro = "Este nome de usuário já está em uso!";
            $voltarEtapa3 = true;
        } else {
            $a = $_SESSION["etapa1"];
            $b = $_SESSION["etapa2"];

            $sql = "INSERT INTO cliente (nome, sobrenome, email_cliente, senha, user)
                    VALUES ('{$a['nome']}', '{$a['sobrenome']}', '{$b['email']}', '{$b['senha']}', '$user')";

            if ($conexao->query($sql)) {
                session_destroy();
                echo "<script>window.location.href='../login.php';</script>";
                exit;
            } else {
                $erro = "Erro ao cadastrar: " . $conexao->error;
            }
        }
    }
}

/* ==========================================================
                    EXIBIR ETAPAS
========================================================== */

/* ======================== ETAPA 1 ======================== */
if (!isset($_SESSION["etapa1"])) {
?>
    <div class="progress-container">
        <div class="progress-bar">
            <div class="progress-line"></div>
            <div class="progress-line-fill" style="width: 0%"></div>

            <div class="step active">
                <div class="step-circle">1</div>
                <div class="step-label">Identidade</div>
            </div>

            <div class="step"><div class="step-circle">2</div><div class="step-label">Segurança</div></div>
            <div class="step"><div class="step-circle">3</div><div class="step-label">Usuário</div></div>
        </div>
    </div>

    <div class="form-content">
        <h1>Primeiro Passo</h1>
        <p class="form-subtitle">Informe seu nome e sobrenome</p>

        <form method="POST">
            <div class="form-horizontal">
                <div class="form-left">
                    <div class="input-group">
                        <label>Nome</label>
                        <input type="text" name="nome" required>
                    </div>
                </div>

                <div class="form-right">
                    <div class="input-group">
                        <label>Sobrenome</label>
                        <input type="text" name="sobrenome" required>
                    </div>
                </div>
            </div>

            <button type="submit" name="etapa" value="1">Continuar</button>
        </form>
    </div>

<?php
exit;
}

/* ======================== ETAPA 2 ======================== */
if (!isset($_SESSION["etapa2"]) || isset($voltarEtapa2)) {

$dados = $_SESSION["etapa1"];
?>
    <div class="progress-container">
        <div class="progress-bar">
            <div class="progress-line"></div>
            <div class="progress-line-fill" style="width: 33%"></div>

            <div class="step completed"><div class="step-circle">✓</div><div class="step-label">Identidade</div></div>
            <div class="step active"><div class="step-circle">2</div><div class="step-label">Segurança</div></div>
            <div class="step"><div class="step-circle">3</div><div class="step-label">Usuário</div></div>
        </div>
    </div>

    <div class="form-content">
        <h1>Segundo Passo</h1>
        <p class="form-subtitle">Informe e-mail e senha</p>

        <form method="POST">
            <div class="form-horizontal">
                <div class="form-left">
                    <div class="input-group">
                        <label>E-mail</label>
                        <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">
                    </div>
                </div>

                <div class="form-right">
                    <div class="input-group">
                        <label>Senha</label>
                        <input type="password" name="senha" required>
                    </div>

                    <div class="input-group">
                        <label>Confirmar Senha</label>
                        <input type="password" name="confirmarSenha" required>
                    </div>
                </div>
            </div>

            <?php if (isset($erro)) echo "<div class='erro'>$erro</div>"; ?>

            <button type="submit" name="etapa" value="2">Continuar</button>
        </form>
    </div>

<?php
exit;
}

/* ======================== ETAPA 3 ======================== */
?>
    <div class="progress-container">
        <div class="progress-bar">
            <div class="progress-line"></div>
            <div class="progress-line-fill" style="width: 66%"></div>

            <div class="step completed"><div class="step-circle">✓</div><div class="step-label">Identidade</div></div>
            <div class="step completed"><div class="step-circle">✓</div><div class="step-label">Segurança</div></div>
            <div class="step active"><div class="step-circle">3</div><div class="step-label">Usuário</div></div>
        </div>
    </div>

    <div class="form-content">
        <h1>Último Passo</h1>
        <p class="form-subtitle">Escolha um nome de usuário</p>

        <form method="POST">
            <div class="form-horizontal">
                <div class="form-left">
                    <div class="input-group">
                        <label>Nome de Usuário</label>
                        <input type="text" name="user" required value="<?php echo isset($_POST['user']) ? $_POST['user'] : ''; ?>">
                    </div>
                </div>
            </div>

            <?php if (isset($erro)) echo "<div class='erro'>$erro</div>"; ?>

            <button type="submit" name="etapa" value="3">Finalizar Cadastro</button>
        </form>
    </div>

</div>
</body>
</html>