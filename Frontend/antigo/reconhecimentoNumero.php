<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Treino</title>
<link rel="stylesheet" href="css/treinos.css">
</head>

<body>

<header>
<h1 id="titulo">Treino</h1>
</header>

<h2>Pontuação: <span id="pontuacaoNumero">0</span></h2>

<main>
<div class="camera-container">
  <video id="webcam" autoplay playsinline></video>
  <canvas id="output_canvas"></canvas>
</div>

<div class="controls">
  <button id="webcamButton">ATIVAR WEBCAM</button>
  <p id="recognizedGesture">Gesto detectado: -</p>
</div>
</main>

<!-- MediaPipe -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>

<!-- Script -->
<script src="js/numero.js"></script>

</body>
</html>