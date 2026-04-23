<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $telefone = $_POST['telefone'];
    $nasc = $_POST['nasc']; // 🔥 corrigido

    // ✅ valida senha antes de tudo
    if ($senha !== $confirm) {
        echo "<script>alert('As senhas não coincidem');</script>";
        exit;
    }

    // ✅ verifica email duplicado
    $check = $conn->prepare("SELECT id_user FROM user WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('Email já cadastrado');</script>";
        exit;
    }

    // 🔐 criptografia
    $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

    // 🔥 campos obrigatórios do banco
    $experiencia = "iniciante";
    $nivel = "1";

    // 🔒 prepared statement correto
    $stmt = $conn->prepare("
        INSERT INTO user 
        (nome, email, senha, telefone, data_nasc, experiencia, nivel) 
        VALUES (?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("sssssss", $nome, $email, $senhaHash, $telefone, $nasc, $experiencia, $nivel);

    if ($stmt->execute()) {
        echo "<script>alert('Cadastro realizado com sucesso!'); window.location='login.php';</script>";
    } else {
        echo "<script>alert('Erro ao cadastrar');</script>";
    }

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HandCam · Crie sua conta</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/cadastro.css">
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

    <!-- HERO SECTION -->
    <div class="hero">
        <div class="register-container">
            <div class="register-card">

                <!-- HEADER -->
                <div class="brand-header">
                    <h1>HANDCAM</h1>
                    <p>comunicação sem barreiras</p>
                </div>

                <!-- FORM -->
                <div class="account-content">
                    <div class="welcome-title">
                        <h2>Crie sua Conta!</h2>
                        <div class="greeting">
                            <span>Junte-se à nossa comunidade</span>
                        </div>
                    </div>
                    
                    <form class="register-form" method="post">

                        <div class="input-group">
                            <label>Nome</label>
                            <div class="input-field">
                                <input type="text" name="nome" placeholder="Nome" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label>E-mail</label>
                            <div class="input-field">
                                <input type="email" name="email" placeholder="seu@email.com" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label>Telefone</label>
                            <div class="input-field">
                                <input type="text" name="telefone" placeholder="(00) 00000-0000" maxlength="11" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label>Data de Nascimento</label>
                            <div class="input-field">
                                <input type="date" name="nasc" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label>Senha</label>
                            <div class="input-field">
                                <input type="password" name="password" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label>Confirmar Senha</label>
                            <div class="input-field">
                                <input type="password" name="confirm_password" placeholder="••••••••" required>
                            </div>
                        </div>

                        <div class="login-prompt">
                            <span>Já possui uma conta?</span>
                            <a href="login.php">Faça login agora!</a>
                        </div>

                        <button type="submit" class="btn-register">
                            <span>Cadastrar</span>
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