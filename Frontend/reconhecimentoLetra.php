<?php
session_start();
include 'db.php';

// 🔒 VERIFICAÇÃO CORRETA
if (!isset($_SESSION['id_user'])) {
    echo "Erro: usuário não logado";
    exit;
}

// 🔥 padrão correto do sistema
$id_user = $_SESSION['id_user'];
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<title>Reconhecimento</title>
<link rel="stylesheet" href="css/reconhecimentoLetra.css">
</head>

<body>

<h1 id="titulo"></h1>

<h2>Pontuação: <span id="pontuacaoAlfabeto">0</span></h2>

<!-- 🎥 Webcam -->
<video id="webcam" autoplay playsinline></video>
<canvas id="output_canvas"></canvas>

<button id="webcamButton">ATIVAR WEBCAM</button>

<p id="recognizedGesture">-</p>

<!-- MediaPipe -->
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/hands/hands.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>

<script>
    // envia resultado pro backend (igual ao de perguntas)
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

<script src="js/alfabeto.js"></script>

</body>
</html>