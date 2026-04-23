<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

//pegar nome do usuário 
$sql = "SELECT nome FROM user WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

$nome = $user['nome'] ?? "Usuário";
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
            <a href="logout.php"><i class="fas fa-sign-out-alt me-1"></i> Sair</a>
        </div>
    </div>

    <!-- HERO -->
    <div class="hero">
        <div class="container-fluid h-100">
            <div class="row h-100 g-0">
                
                <!-- ESQUERDA -->
                <div class="col-lg-6 left">
                    <div style="position: relative;" id="handContainer">

                        <!-- saudação dinâmica -->
                        <div class="greeting-bubble" id="greetingBubble">
                            <i class="fas fa-hands me-2"></i>
                            <?php echo "Oi, $nome!"; ?>
                        </div>

                        <img src="imagens/mao.png" alt="Mão em Libras" class="logocenter" id="dynamicHand">
                    </div>
                </div>

                <!-- DIREITA -->
                <div class="col-lg-6 right">
                    <div class="btn-group-custom-inicial">
                        <button id="alfabetoBtn" class="btn btn-custom">Alfabeto</button>
                        <button id="numerosBtn" class="btn btn-custom">Números</button>
                        <button id="perguntaBtn" class="btn btn-custom">Perguntas</button>
                        <button id="palavrasBtn" class="btn btn-custom">Palavras</button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script src="js/inicio.js"></script>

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

</div>
</body>
</html>