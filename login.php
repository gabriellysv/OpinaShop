<?php session_start(); ?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Login - Sistema</title>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

body {
    margin: 0;
    height: 100vh;
    background: #9774ddff;
    font-family: 'Inter', sans-serif;
    display: flex;
    justify-content: center;
    align-items: center;
}

    .container {
        width: 1150px;
        height: 650px;
        background: #00000020;
        border-radius: 30px;
        display: flex;
        overflow: hidden;
        backdrop-filter: blur(7px);
        box-shadow: 0px 10px 55px rgba(0,0,0,0.25);
    }

    /* LADO ESQUERDO */
    .left {
        width: 45%;
        background: #1E1E1E;
        padding: 65px;
        color: white;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .left h1 {
        font-size: 40px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .left p {
        font-size: 16px;
        opacity: 0.8;
        margin-bottom: 40px;
    }

    label {
        display: block;
        margin-bottom: 5px;
        font-size: 15px;
        opacity: .9;
    }

    .input-group {
        margin-bottom: 28px;
    }

    input {
        width: 100%;
        padding: 12px;
        border: none;
        border-bottom: 2px solid #555;
        background: none;
        outline: none;
        font-size: 16px;
        color: #fff;
        transition: .3s;
    }

    input:focus {
        border-bottom: 2px solid #CBFF8C;
    }

    button {
        width: 50%;
        padding: 12px;
        border: none;
        border-radius: 20px;
        background: #7ed957;
        cursor: pointer;
        margin-top: 20px;
        transition: .3s;
        font-weight: bold;
    }

    button:hover {
        background: white;
    }

    .cadastro {
        margin-top: 40px;
        font-size: 14px;
    }

    .cadastro a {
        background: #7ed957;
        padding: 8px 18px;
        border-radius: 20px;
        color: #000;
        text-decoration: none;
        font-weight: bold;
    }

    /* LADO DIREITO */
    .right {
    width: 50%;
    background: #9B6EF3;
    position: relative;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 0;
}

.right img {
    width: 155%;
    height: 160%;
    object-fit: contain; /* garante proporção perfeita */
    object-position: center;
    user-select: none;
    pointer-events: none;
}


    .welcome {
    position: absolute;
    top: 30px;
    left: 35px;
    color: #000000b8;
    font-size: 32px;
    font-weight: 700; /* Alterado de 700 para 300 */
    font-family: 'Inter', sans-serif; /* NOVA LINHA - mesma fonte do body */
}
    /* ERRO */
    .text-danger {
        margin-top: 15px;
        color: #ff6b6b;
        font-weight: bold;
    }
    .left h1 {
    font-size: 40px;
    font-weight: 700;
    margin-bottom: 8px;
    font-family: 'Plus Jakarta Sans', sans-serif; /* NOVA LINHA */
}
</style>
</head>

<body>

<div class="container">

    <!-- LADO ESQUERDO -->
    <div class="left">
        <h1>Login</h1>
        <p>Insira as informações da sua conta.</p>

        <form action="./processos/validaLogin.php" method="POST">

            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>

            <div class="input-group">
                <label>Senha</label>
                <input type="password" name="senha" required>
            </div>

            <button type="submit">Entrar</button>

            <div class="cadastro">
                Não possui uma conta?
                <a href="./pages/cadastroCliente.php">Cadastre-se</a>
            </div>

            <?php if (isset($_SESSION['erro'])): ?>
                <div class="text-danger">
                    <?= $_SESSION['erro']; unset($_SESSION['erro']); ?>
                </div>
            <?php endif; ?>

        </form>
    </div>

    <!-- LADO DIREITO -->
    <div class="right">
        <div class="welcome"><b>Bem vindo(a) ao</b></div>

        <!-- IMAGEM ÚNICA (MÃOS + LOGO + BALÕES) -->
        <img src="img/arte-login.png" alt="Arte Login">
    </div>

</div>

</body>
</html>
