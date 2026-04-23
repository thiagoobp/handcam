<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// Recupera o modo
$modo = $_GET['modo'] ?? 1; // Padrão para modo 1 se não for informado

// pega pontos da aula 1
$sql = "SELECT pontuacao 
        FROM progresso 
        WHERE id_user = ? AND id_aula = 1";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$res = $stmt->get_result();

$row = $res->fetch_assoc();
$pontos = $row['pontuacao'] ?? 0;

// Definir as condições para liberar níveis baseado no modo
if ($modo == 1) {
    // Modo 1: Alfabeto
    $liberaMedio = ($pontos >= 120);
    $liberaDificil = ($pontos >= 300);
} elseif ($modo == 2) {
    // Modo 2: Números
    $liberaMedio = ($pontos >= 100);
    $liberaDificil = ($pontos >= 190);
} else {
    // Caso o modo seja inválido
    echo "Modo inválido!";
    exit;
}

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<title>Treino de Libras</title>
<link rel="stylesheet" href="css/escolhaNivel.css" />
</head>

<body>

<div class="topbar">
    <div class="menu">
        <h1>Selecione o nível</h1>
    </div>
</div>

<div class="hero">

    <div class="btn-group-custom-nivel">

        <button class="btn btn-custom" onclick="irParaLetras('facil')">
            Fácil
        </button>

        <button class="btn btn-custom" id="btnMedio">
            Médio <?= $liberaMedio ? "" : "🔒" ?>
        </button>

        <button class="btn btn-custom" id="btnDificil">
            Difícil <?= $liberaDificil ? "" : "🔒" ?>
        </button>

    </div>

</div>

<footer>
    <p>Projeto educacional – Libras & IA</p>
</footer>

<script src="js/nivel.js"></script>

</body>
</html>