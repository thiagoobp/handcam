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
<title>Treino de Libras - Números</title>
<link rel="stylesheet" href="css/treinos.css" />
</head>
<body>

<header>
<h1>🖐️ Treino de Libras</h1>
<p>Reconhecimento de números usando Visão Computacional</p>
</header>

<main>
<h2>Escolha um número</h2>

<div class="letras">
<a href="reconhecimentoNumero.php?numero=0">0</a>
<a href="reconhecimentoNumero.php?numero=1">1</a>
<a href="reconhecimentoNumero.php?numero=2">2</a>
<a href="reconhecimentoNumero.php?numero=3">3</a>
<a href="reconhecimentoNumero.php?numero=4">4</a>
<a href="reconhecimentoNumero.php?numero=5">5</a>
<a href="reconhecimentoNumero.php?numero=6">6</a>
<a href="reconhecimentoNumero.php?numero=7">7</a>
<a href="reconhecimentoNumero.php?numero=8">8</a>
<a href="reconhecimentoNumero.php?numero=9">9</a>
</div>

</main>

<footer>
<p>Projeto educacional – Libras & IA</p>
</footer>

</body>
</html>