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
<p>Escolha o nível</p>
</header>

<main>

<h2 id="modoTitulo">Escolha o nível</h2>

<button onclick="irParaLetras('facil')">Fácil</button>
<button id="btnMedio" onclick="irParaLetras('medio')">Médio 🔒</button>
<button id="btnDificil" onclick="irParaLetras('dificil')">Difícil 🔒</button>

</main>

<footer>
<p>Projeto educacional – Libras & IA</p>
</footer>

<script src="js/nivel.js"></script>

</body>
</html>