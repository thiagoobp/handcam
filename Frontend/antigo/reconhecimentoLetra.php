
<?php
session_start();
include 'db.php';

$usuario_id = $_SESSION['usuario_id'];

// Verifica sessão
if (!isset($_SESSION['usuario_id'])) {
    echo "erro: usuario nao logado";
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Reconhecimento</title>
<link rel="stylesheet" href="css/treinos.css">
</head>

<body>

<h1 id="titulo"></h1>

<h2>Pontuação: <span id="pontuacaoAlfabeto">0</span></h2>

<video id="webcam" autoplay playsinline></video>
<canvas id="output_canvas"></canvas>

<button id="webcamButton">ATIVAR WEBCAM</button>

<p id="recognizedGesture">-</p>

<!-- MediaPipe -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>

<script src="js/alfabeto.js"></script>

</body>
</html>
