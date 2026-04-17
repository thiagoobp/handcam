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
<meta charset="UTF-8" />
<title>Treino de Libras</title>
<link rel="stylesheet" href="css/treinos.css" />
</head>

<body>

<header>
<h1>🖐️ Treino de Libras</h1>
<p>Reconhecimento de letras usando Visão Computacional</p>
</header>

<main>

<button onclick="carregarPergunta()">Nova Pergunta</button>
<h3 id="recognizedGesture"></h3>

<h3>Pontuação: <span id="pontuacaoPerguntas">0</span></h3><h2 id="pergunta"></h2>

<div class="respostas">
<button onclick="verificar('a')" id="a"></button>
<button onclick="verificar('b')" id="b"></button>
<button onclick="verificar('c')" id="c"></button>
<button onclick="verificar('d')" id="d"></button>

</div>

<br><br>

<video id="webcam" width="480" height="360" autoplay playsinline></video>
<canvas id="output_canvas"></canvas>

<br>

<button id="webcamButton">ATIVAR WEBCAM</button>

</main>

<footer>
<p>Projeto educacional – Libras & IA</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>
<script>
modo = "pergunta";
</script>
<script src="js/perguntas.js"></script>
</body>
</html>