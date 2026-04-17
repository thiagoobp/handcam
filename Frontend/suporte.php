<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HandCam · Suporte</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Font Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/suporte.css">
    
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

    <!-- HERO SECTION com informações de suporte -->
    <div class="hero">
        <div class="support-container">
            <div class="support-card">
                <!-- Cabeçalho com HANDCAM -->
                <div class="brand-header">
                    <h1>HANDCAM</h1>
                    <p>comunicação sem barreiras</p>
                </div>

                <!-- Conteúdo de suporte -->
                <div class="support-content">
                    <div class="welcome-title">
                        <h2>Central de Suporte</h2>
                        <div class="greeting">
                            <i class="fas fa-headset"></i> Estamos aqui para ajudar você!
                        </div>
                    </div>
                    
                    <!-- Email, WhatsApp e Endereço lado a lado -->
                    <div class="support-options-wrapper">
                        <!-- Opção E-mail -->
                        <div class="support-option">
                            <div class="option-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div class="option-title">E-mail</div>
                            <div class="option-info">
                                <i class="fas fa-inbox"></i> suporte@handcam.com.br
                            </div>
                            <div class="option-info">
                                <i class="fas fa-clock"></i> Resposta em até 24h úteis
                            </div>
                            <a href="mailto:suporte@handcam.com.br" class="option-button">
                                <i class="fas fa-paper-plane"></i> Enviar e-mail
                            </a>
                        </div>

                        <!-- Opção WhatsApp -->
                        <div class="support-option">
                            <div class="option-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div class="option-title">WhatsApp</div>
                            <div class="option-info">
                                <i class="fab fa-whatsapp"></i> (14) 99999-9999
                            </div>
                            <div class="option-info">
                                <i class="fas fa-clock"></i> Segunda a Sexta: 8h às 15h
                            </div>
                            <a href="https://wa.me/5511999999999" target="_blank" class="option-button whatsapp-btn">
                                <i class="fab fa-whatsapp"></i> Falar no WhatsApp
                            </a>
                        </div>

                        <!-- Opção Endereço -->
                        <div class="support-option">
                            <div class="option-icon">
                                <i class="fas fa-map-marker-alt"></i>
                            </div>
                            <div class="option-title">Endereço</div>
                            <div class="option-info">
                                <i class="fas fa-building"></i> Rod. Lourenço Lozano - Restinga
                            </div>
                            <div class="option-info">
                                <i class="fas fa-city"></i>  Cabrália Paulista - SP, 17480-000
                            </div>
                            <div class="option-info">
                                <i class="fas fa-clock"></i> Segunda a Sexta: 8h às 15h
                            </div>
                            <a href="https://www.google.com/maps/dir//Etec+Astor+de+Mattos+Carvalho,+Rod.+Louren%C3%A7o+Lozano+-+Restinga,+Cabr%C3%A1lia+Paulista+-+SP,+17480-000/@-23.5668582,-46.660879,12z/data=!3m1!4b1!4m8!4m7!1m0!1m5!1m1!1s0x94bf7f341e55b3bb:0x9dd65caca038d9d2!2m2!1d-49.3211005!2d-22.4793229?entry=ttu&g_ep=EgoyMDI2MDQwMS4wIKXMDSoASAFQAw%3D%3D" target="_blank" class="option-button">
                                <i class="fas fa-map-pin"></i> Ver no mapa
                            </a>
                        </div>
                    </div>
                </div>

                <div class="support-footer">
                    <span><i class="fas fa-hand-sparkles"></i> Atendimento humanizado</span>
                    <span class="handcam-mini"><i class="fas fa-camera"></i> HANDCAM · Libras para todos</span>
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