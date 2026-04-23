<?php
session_start();
include 'db.php';

// 🔒 VERIFICAÇÃO
if (!isset($_SESSION['id_user'])) {
    echo "Erro: usuário não logado";
    exit;
}

$id_user = $_SESSION['id_user'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Reconhecimento</title>

<link rel="stylesheet" href="css/reconhecimentoLetra.css">

<!-- Font Awesome (caso use ícones) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

</head>

<body>

<!-- 🔝 TOPBAR -->
<div class="topbar">
    <div class="logo-container">
        <img src="imagens/logocerto.png" alt="Logo HandCam" class="logoimg">
    </div>

    <div class="menu">
        <a href="suporte.php"><i class="fas fa-life-ring"></i> Suporte</a>
        <a href="termos.php"><i class="fas fa-file-contract"></i> Termos</a>
        <a href="sobre.php"><i class="fas fa-info-circle"></i> Sobre</a>
    </div>
</div>

<!-- 🎯 CONTEÚDO PRINCIPAL -->
<div class="hero">

    <h1 id="titulo"></h1>

    <h2>
        Pontuação: <span id="pontuacaoAlfabeto">0</span>
    </h2>

    <!-- 🎥 Webcam -->
    <video id="webcam" autoplay playsinline></video>
    <canvas id="output_canvas"></canvas>

    <button id="webcamButton">ATIVAR WEBCAM</button>

    <p id="recognizedGesture">-</p>

</div>

<!-- 📦 MediaPipe -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>

<script>
    // 📡 envia resultado pro backend
    function salvarTentativa(resultado, confianca = 0) {
        fetch("salvarPontos.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "resultado=" + encodeURIComponent(resultado) +
                  "&confianca=" + encodeURIComponent(confianca)
        });
    }
</script>

<script src="js/alfabeto.js"></script>

</body>
</html>