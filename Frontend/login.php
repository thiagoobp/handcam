<?php
session_start();
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $senha = $_POST['password'];

    // 🔒 busca usuário
    $stmt = $conn->prepare("SELECT * FROM user WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        // 🔐 verifica senha
        if (password_verify($senha, $user['senha'])) {

            // ✅ SESSÃO PADRÃO DO SISTEMA
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['nome'] = $user['nome'];

            echo "<script>
                alert('Login realizado com sucesso!');
                window.location.href='inicio.php';
            </script>";

        } else {
            echo "<script>alert('Senha incorreta');</script>";
        }

    } else {
        echo "<script>alert('Usuário não encontrado');</script>";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HandCam · Acesse sua conta</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Font Inter -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="logo-container">
        <div class="logo-text">
            <img src="imagens/logocerto.png" alt="Logo HandCam" class="logoimg">
        </div>
    </div>
    <div class="menu">
        <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
        <a href="suporte.php"><i class="fas fa-headset"></i> Suporte</a>
        <a href="termos.php"><i class="fas fa-file-contract"></i> Termos</a>
        <a href="sobre.php"><i class="fas fa-info-circle"></i> Sobre</a>
    </div>
</div>

<!-- HERO -->
<div class="hero">
    <div class="login-container">
        <div class="login-card">

            <div class="brand-header">
                <h1>HANDCAM</h1>
                <p>comunicação sem barreiras</p>
            </div>

            <div class="account-content">
                <div class="welcome-title">
                    <h2>Acesse sua Conta!</h2>
                    <span>Bem-vindo de volta!</span>
                </div>
                
                <form class="login-form" method="post">

                    <div class="input-group">
                        <label>E-mail</label>
                        <div class="input-field">
                            <input type="email" name="email" placeholder="seu@email.com" required>
                        </div>
                    </div>

                    <div class="input-group">
                        <label>Senha</label>
                        <div class="input-field">
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="signup-prompt">
                        <span>Não tem uma conta?</span>
                        <a href="cadastro.php">Crie agora!</a>
                    </div>

                    <button type="submit" class="btn-access">
                        Acessar
                    </button>

                </form>
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- VLibras -->
      <div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
        <div class="vw-plugin-top-wrapper"></div>
    </div>

    <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
    <script>
        new window.VLibras.Widget('https://vlibras.gov.br/app');
    </script>

</body>
</html>