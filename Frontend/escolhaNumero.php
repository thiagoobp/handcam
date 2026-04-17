<?php
session_start();
include 'db.php';

// verifica login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// busca nível do usuário no banco
$sql = "SELECT nivel FROM user WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$res = $stmt->get_result();

$user = $res->fetch_assoc();
$nivel = $user['nivel'] ?? 'facil';
// busca aulas (letras) disponíveis baseado no nível
$sql2 = "
SELECT id_aula, nome
FROM aula
ORDER BY nome
";
$result = $conn->query($sql2);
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

</div>

<h2 id="tituloNivel"></h2>

<div id="letras"></div></main>

<footer>
<p>Projeto educacional – Libras & IA</p>
</footer>
<script src="js/escolha_numeros.js"></script>

</body>
</html>