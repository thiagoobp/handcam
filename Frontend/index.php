<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HandCam · Libras para todos</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/index.css">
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
            <a href="suporte.php"><i class="fas fa-life-ring me-1"></i> Suporte</a>
            <a href="termos.php"><i class="fas fa-file-contract me-1"></i> Termos</a>
            <a href="sobre.php"><i class="fas fa-info-circle me-1"></i> Sobre</a>

            <?php if (isset($_SESSION['id_user'])): ?>
                <a href="dashboard.php"><i class="fas fa-user me-1"></i> Minha Conta</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Sair</a>
            <?php endif; ?>
        </div>
    </div>

    <!-- HERO -->
    <div class="hero">
        <div class="container-fluid h-100">
            <div class="row h-100 g-0">
                
                <!-- ESQUERDA -->
                <div class="col-lg-6 left">
                    <div style="position: relative;" id="handContainer">
                        
                        <div class="greeting-bubble" id="greetingBubble">
                            <i class="fas fa-hands me-2"></i>
                            <?php 
                            if (isset($_SESSION['nome'])) {
                                echo "Oi, " . $_SESSION['nome'] . "!";
                            } else {
                                echo "Oi! Seja bem-vindo!";
                            }
                            ?>
                        </div>

                        <img src="imagens/mao.png" alt="Mão em Libras" class="logocenter" id="dynamicHand">
                    </div>
                </div>

                <!-- DIREITA -->
                <div class="col-lg-6 right">
                    <div class="title">
                        Comunicação sem <span class="highlight">BARREIRAS</span>
                    </div>
                    <div class="subtitle">
                        começa aqui!
                    </div>
                    
                    <div class="btn-group-custom">

                        <?php if (isset($_SESSION['id_user'])): ?>
                            <!-- usuário logado -->
                            <button class="btn btn-custom" onclick="irDashboard()">
                                <i class="fas fa-play me-2"></i>Continuar
                            </button>
                        <?php else: ?>
                            <!-- visitante -->
                            <button class="btn btn-custom" onclick="irLogin()">
                                <i class="fas fa-sign-in-alt me-2"></i>Entrar
                            </button>

                            <button class="btn btn-custom btn-outline-custom" onclick="irCadastro()">
                                <i class="fas fa-user-plus me-2"></i>Cadastrar
                            </button>
                        <?php endif; ?>

                    </div>

                    <div class="mt-5 text-muted" style="font-size: 1rem;">
                        <span class="mx-3">|</span>
                        <i class="fas fa-check-circle text-primary me-1"></i> Comunidade inclusiva
                    </div>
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

    <!-- JS -->
    <script>
        function irLogin() {
            window.location.href = "login.php";
        }

        function irCadastro() {
            window.location.href = "cadastro.php";
        }

        function irDashboard() {
            window.location.href = "inicio.php";
        }
    </script>

    <script src="js/index.js"></script>

</body>
</html>