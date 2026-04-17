<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HandCam · Termos de Uso</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/termos.css">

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
    
    <!-- HERO SECTION -->
    <div class="hero">
        <div class="container-fluid h-100">
            <div class="row h-100 g-0">
                
                <!-- COLUNA ESQUERDA (imagem / espaço para conteúdo visual) -->
                <div class="col-lg-6 left">
                    <div style="position: relative;" id="termsContainer">
                        <!-- Balão de saudação -->
                        <div class="greeting-bubble" id="greetingBubble">
                            <i class="fas fa-gavel me-2"></i>Leia com atenção!
                        </div>
                        <i class="fas fa-file-contract" style="font-size: 12rem; color: rgba(255,255,255,0.3); filter: drop-shadow(0 0 20px rgba(0,212,255,0.3));" id="termsIcon"></i>
                    </div>
                </div>

                <!-- COLUNA DIREITA (conteúdo dos termos) -->
                <div class="col-lg-6 right">
                    <div class="title">
                        Termos de <span class="highlight">USO</span>
                    </div>
                    <div class="subtitle">
                        e Política de Privacidade
                    </div>
                    
                    <div class="terms-scroll">
                        <!-- Sobre o HandCam -->
                        <div class="terms-section">
                            <h4><i class="fas fa-info-circle"></i> Sobre o HandCam</h4>
                            <p>O HandCam é uma plataforma educacional dedicada ao ensino da Língua Brasileira de Sinais (Libras) através de recursos interativos e gamificados. Nosso objetivo é promover inclusão social e acessibilidade, conectando pessoas surdas e ouvintes por meio da tecnologia.</p>
                        </div>

                        <!-- Acesso à Câmera -->
                        <div class="terms-section">
                            <h4><i class="fas fa-video"></i> Acesso à Câmera</h4>
                            <div class="camera-highlight">
                                <p><strong><i class="fas fa-question-circle"></i> Por que precisamos do acesso?</strong></p>
                                <p>O HandCam utiliza tecnologia de reconhecimento de gestos para ensinar Libras de forma interativa. A câmera é essencial para:</p>
                                <ul class="terms-list">
                                    <li><i class="fas fa-hand-peace"></i> <strong>Reconhecimento de gestos</strong> - Analisamos seus movimentos para verificar se os sinais estão corretos</li>
                                    <li><i class="fas fa-chart-line"></i> <strong>Feedback em tempo real</strong> - Receba correções e dicas durante os exercícios</li>
                                    <li><i class="fas fa-gamepad"></i> <strong>Jogos interativos</strong> - Os jogos educativos dependem do reconhecimento de gestos</li>
                                    <li><i class="fas fa-chart-simple"></i> <strong>Progresso personalizado</strong> - Acompanhamos sua evolução baseado na precisão dos movimentos</li>
                                </ul>
                            </div>
                            
                            <div class="privacy-highlight">
                                <p><strong><i class="fas fa-shield-alt"></i> Como protegemos sua privacidade?</strong></p>
                                <ul class="terms-list">
                                    <li><i class="fas fa-laptop"></i> <strong>Processamento local</strong> - As imagens são processadas no seu dispositivo, NUNCA enviadas aos nossos servidores</li>
                                    <li><i class="fas fa-toggle-on"></i> <strong>Sob seu controle</strong> - Você pode desativar a câmera a qualquer momento</li>
                                    <li><i class="fas fa-clock"></i> <strong>Apenas durante o uso</strong> - A câmera só é ativada quando você está praticando Libras</li>
                                    <li><i class="fas fa-trash-alt"></i> <strong>Sem gravações</strong> - Não gravamos, armazenamos ou compartilhamos nenhuma imagem</li>
                                </ul>
                                <p style="margin-top: 0.5rem; font-size: 0.9rem;"><i class="fas fa-lock" style="color: #28a745;"></i> <strong>Importante:</strong> A HandCam nunca terá acesso às imagens da sua câmera. Todo o processamento é local e seguro.</p>
                            </div>
                        </div>

                        <!-- Coleta de Dados -->
                        <div class="terms-section">
                            <h4><i class="fas fa-database"></i> Coleta de Dados</h4>
                            <p>Para oferecer uma experiência personalizada, coletamos:</p>
                            <ul class="terms-list">
                                <li><i class="fas fa-user"></i> <strong>Dados de cadastro</strong> - Nome, e-mail e senha (criptografada)</li>
                                <li><i class="fas fa-chart-line"></i> <strong>Dados de desempenho</strong> - Progresso nos jogos e histórico de aprendizado</li>
                                <li><i class="fas fa-chart-simple"></i> <strong>Dados de uso</strong> - Funcionalidades acessadas e preferências</li>
                            </ul>
                            <p><strong>Nunca coletamos:</strong> Imagens da sua câmera, dados biométricos ou informações financeiras.</p>
                        </div>

                        <!-- Segurança -->
                        <div class="terms-section">
                            <h4><i class="fas fa-shield-alt"></i> Segurança dos Dados</h4>
                            <ul class="terms-list">
                                <li><i class="fas fa-lock"></i> <strong>Criptografia AES-256</strong> - Todos os dados são transmitidos e armazenados de forma segura</li>
                                <li><i class="fas fa-server"></i> <strong>Servidores certificados</strong> - Utilizamos infraestrutura com certificação internacional</li>
                                <li><i class="fas fa-users"></i> <strong>Acesso restrito</strong> - Apenas administradores autorizados têm acesso aos dados</li>
                            </ul>
                        </div>

                        <!-- Seus Direitos LGPD -->
                        <div class="terms-section">
                            <h4><i class="fas fa-user-check"></i> Seus Direitos (LGPD)</h4>
                            <ul class="terms-list">
                                <li><i class="fas fa-eye"></i> Acessar todos os dados que possuímos sobre você</li>
                                <li><i class="fas fa-pen"></i> Solicitar correção de dados incompletos ou desatualizados</li>
                                <li><i class="fas fa-trash-alt"></i> Solicitar a exclusão dos seus dados e encerramento da conta</li>
                                <li><i class="fas fa-ban"></i> Revogar seu consentimento a qualquer momento</li>
                            </ul>
                            <p>Para exercer seus direitos, entre em contato: <strong style="color: #00d4ff;">privacidade@handcam.com.br</strong></p>
                        </div>

                        <!-- Responsabilidades do Usuário -->
                        <div class="terms-section">
                            <h4><i class="fas fa-gavel"></i> Responsabilidades do Usuário</h4>
                            <ul class="terms-list">
                                <li><i class="fas fa-check-circle"></i> Utilizar a plataforma apenas para fins educacionais</li>
                                <li><i class="fas fa-key"></i> Não compartilhar sua conta com terceiros</li>
                                <li><i class="fas fa-laptop-code"></i> Manter seus dados de acesso em segurança</li>
                                <li><i class="fas fa-heart"></i> Respeitar o ambiente inclusivo que buscamos promover</li>
                            </ul>
                        </div>

                        <!-- Disposições Gerais -->
                        <div class="terms-section">
                            <h4><i class="fas fa-file-signature"></i> Disposições Gerais</h4>
                            <ul class="terms-list">
                                <li><i class="fas fa-balance-scale"></i> Estes termos são regidos pelas leis brasileiras</li>
                                <li><i class="fas fa-gavel"></i> Foro da comarca de São Paulo - SP</li>
                                <li><i class="fas fa-calendar-alt"></i> Última atualização: 01 de Abril de 2025</li>
                            </ul>
                        </div>
                    </div>
                    
                    <div class="btn-group-custom">
                        <a href="cadastro.php" class="btn btn-custom" id="concordoBtn">
                            <i class="fas fa-check me-2"></i>Li e concordo
                        </a>
                        <a href="index.php" class="btn btn-custom btn-outline-custom" id="voltarBtn">
                            <i class="fas fa-arrow-left me-2"></i>Voltar
                        </a>
                    </div>

                    <!-- pequenos diferenciais -->
                    <div class="mt-4 text-muted" style="font-size: 1rem;">
                        <span class="mx-3">|</span>
                        <i class="fas fa-hand-sparkles text-primary me-1"></i> Transparência e confiança
                        <span class="mx-3">|</span>
                        <i class="fas fa-camera me-1"></i> HANDCAM · Libras para todos
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/termos.js"></script>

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