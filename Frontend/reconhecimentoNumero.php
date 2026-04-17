<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// 🔥 BUSCAR NIVEL (ESTAVA FALTANDO)
$sql = "SELECT nivel FROM user WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$res = $stmt->get_result();

$user = $res->fetch_assoc();
$nivel = $user['nivel'] ?? 'facil';
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Treino de Números</title>
<link rel="stylesheet" href="css/treinos.css">
</head>

<body>

<header>
<h1 id="titulo">Treino de Números</h1>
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
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/drawing_utils/drawing_utils.js"></script>

<!-- Script principal -->
<script src="js/numero.js"></script>

</body>
</html>