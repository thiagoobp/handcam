<?php
session_start();
include 'db.php';

// 🔒 corrigido (padrão do sistema)
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];
?>
<script>
const alunoId = "<?php echo $id_user; ?>";
</script>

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

<h3>Pontuação: <span id="pontuacaoPerguntas">0</span></h3>

<h2 id="pergunta"></h2>

<div class="respostas">
    <button onclick="verificar('a')" id="a"></button>
    <button onclick="verificar('b')" id="b"></button>
    <button onclick="verificar('c')" id="c"></button>
    <button onclick="verificar('d')" id="d"></button>
</div>

<br><br>

<!-- 🎥 Webcam -->
<video id="webcam" width="480" height="360" autoplay playsinline></video>
<canvas id="output_canvas"></canvas>

<br>

<button id="webcamButton">ATIVAR WEBCAM</button>

</main>

<footer>
<p>Projeto educacional – Libras & IA</p>
</footer>

<!-- 🔥 MediaPipe -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>

<script>
    // 🔥 modo global usado no JS
const modo = "Perguntas";
    // 🔥 envia resultado pro PHP (integração com banco)
    function salvarTentativa(resultado, confianca = 0) {

        fetch("salvar_tentativa.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },
            body: "resultado=" + resultado + "&confianca=" + confianca
        });
    }
</script>

<script src="js/perguntas.js"></script>

</body>
</html>