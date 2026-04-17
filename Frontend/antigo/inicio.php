<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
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
    <link rel="stylesheet" href="css/inicio.css">
</head>
<body>

    <!-- TOPBAR com espaço reservado para logo -->
    <div class="topbar">
        <div class="logo-container">
            <div class="logo-text"><img src="imagens/logocerto.png" alt="Logo HandCam" class="logoimg"></div>
        </div>
        <div class="menu">
            <a href="suporte.php"><i class="fas fa-life-ring me-1"></i> Suporte</a>
            <a href="termos.php"><i class="fas fa-file-contract me-1"></i> Termos</a>
            <a href="sobre.php"><i class="fas fa-info-circle me-1"></i> Sobre</a>
        </div>
    </div>

    <!-- HERO SECTION -->
    <div class="hero">
        <div class="container-fluid h-100">
            <div class="row h-100 g-0">
                
                <!-- COLUNA ESQUERDA (imagem / espaço para conteúdo visual) -->
                <div class="col-lg-6 left">
                    <div style="position: relative;" id="handContainer">
                        <!-- Balão de saudação -->
                        <div class="greeting-bubble" id="greetingBubble">
                            <i class="fas fa-hands me-2"></i>Oi! Seja bem-vindo!
                        </div>
                        <img src="imagens/mao.png" alt="Mão em Libras" class="logocenter" id="dynamicHand">
                    </div>
                </div>

                <!-- COLUNA DIREITA (chamada principal) -->
                <div class="col-lg-6 right">
                    <div class="btn-group-custom-inicial">
                        <button class="btn btn-custom" id="alfabetoBtn">
                            Alfabeto
                        </button>
                        <button class="btn btn-custom" id="numerosBtn">
                            Numeros
                        </button>
                        <button class="btn btn-custom" id="perguntaBtn">
                            Perguntas
                        </button>
                         <button class="btn btn-custom" id="palavrasBnt">
                            Palavras
                        </button>
                    </div>

                </div>
            </div>
        </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/inicio.js"></script>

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