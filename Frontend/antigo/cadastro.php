<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $telefone = $_POST['telefone'];
    $nasc = $_POST['nasc'];


    // 🔒 prepared statement (seguro)
    $stmt = $conn->prepare("INSERT INTO usuarios (nome, email, senha, telefone, nascimento) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $nome, $email, $senha, $telefone, $nasc);

    if ($stmt->execute()) {
        echo "<script>alert('Cadastro realizado com sucesso!');</script>";
    } else {
        echo "<script>alert('Erro ao cadastrar');</script>";
    }

    $stmt->close();

    if ($_POST['password'] !== $_POST['confirm_password']) {
    echo "<script>alert('As senhas não coincidem');</script>";
    exit;
}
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
            <div class="logo-text"><img src="imagens/logocerto.png" alt="Logo HandCam" class="logoimg"></div>
        </div>
        <div class="menu">
            <a href="index.php"><i class="fas fa-home"></i> Inicio</a>
            <a href="suporte.php"><i class="fas fa-headset"></i> Suporte</a>
            <a href="termos.php"><i class="fas fa-file-contract"></i> Termos</a>
            <a href="sobre.php"><i class="fas fa-info-circle"></i> Sobre</a>
        </div>
    </div>

    <!-- HERO SECTION com formulário de cadastro centralizado -->
    <div class="hero">
        <div class="register-container">
            <div class="register-card">
                <!-- Cabeçalho com HANDCAM -->
                <div class="brand-header">
                    <h1>HANDCAM</h1>
                    <p>comunicação sem barreiras</p>
                </div>

                <!-- Conteúdo da conta -->
                <div class="account-content">
                    <div class="welcome-title">
                        <h2>Crie sua Conta!</h2>
                        <div class="greeting">
                           
                            <span>Junte-se à nossa comunidade</span>
                        </div>
                    </div>
                    
                    <form class="register-form" id="registerForm" method="post">

                     <div class="input-group">
                            <label for="nome">Nome</label>
                            <div class="input-field">
                                <input type="nome" name="nome" placeholder="nome" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label for="email">E-mail</label>
                            <div class="input-field">
                                <input type="email" name="email" placeholder="seu@email.com" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label for="telefone"> Telefone </label>
                            <div class="input-field">
                                <input type="text" name="telefone" placeholder="(00) 00000-0000" maxlength="11" required>
                            </div>
                        </div>

                         <div class="input-group">
                            <label for="nasc"> Data de Nascimento </label>
                            <div class="input-field">
                                <input type="date" name="nasc" placeholder="XX/XX/XX" required>
                            </div>
                        </div>

                        <div class="input-group">
                            <label for="password">Senha</label>
                            <div class="input-field">
                                <input type="password" name="password" placeholder="••••••••" required>
                            </div>
                        </div>


                        <div class="input-group">
                            <label for="confirm_password">Confirmar Senha</label>
                            <div class="input-field">
                        
                                <input type="password" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
                            </div>
                            <div class="password-error" id="passwordError">
                            
                                <span>As senhas não coincidem</span>
                            </div>
                            <div class="success-message" id="successMessage">
                                
                                <span>Senhas coincidem!</span>
                            </div>
                        </div>

                        <div class="login-prompt">
                            
                            <span>Já possui uma conta?</span>
                            <a href="login.php">Faça login agora!</a>
                        </div>

                        <button type="submit" class="btn-register" id="registerBtn">
                            <span>Cadastrar</span>
                           
                        </button>
                    </form>
                </div>
            </div>
        </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!--Botão do VLibras --> 
    <div vw class="enabled">
  <div vw-access-button class="active"></div>
  <div vw-plugin-wrapper>
    <div class="vw-plugin-top-wrapper"></div>
  </div>
</div>

<script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
<script>
  new window.VLibras.Widget('https://vlibras.gov.br/app');
</script>

</body>
</html>