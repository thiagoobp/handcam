<?php
session_start();
include 'db.php';

// 🔒 proteção de rota
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// soma pontos do usuário
$sql = "SELECT pontuacao 
        FROM progresso 
        WHERE id_user = ? AND id_aula = 1";
        
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$res = $stmt->get_result();

$row = $res->fetch_assoc();
$pontos = $row['pontuacao'] ?? 0;

// desbloqueio por pontos
$liberaMedio = ($pontos >= 100);
$liberaDificil = ($pontos >= 300);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<title>Treino de Libras</title>
<link rel="stylesheet" href="css/escolhaNivel.css" />
</head>
<body>

<header>
<h1>🖐️ Treino de Libras</h1>
<p>Reconhecimento de letras usando Visão Computacional</p>
</header>

<main>

<h2>Escolha o nível</h2>

<!-- Fácil sempre liberado -->
<button onclick="irParaLetras('facil')">Fácil</button>

<!-- Médio -->
<button 
    id="btnMedio" 
    onclick="<?php echo $liberaMedio ? "irParaLetras('medio')" : "alert('Complete o nível fácil primeiro!')"; ?>"
>
    Médio <?php echo $liberaMedio ? "" : "🔒"; ?>
</button>

<!-- Difícil -->
<button 
    id="btnDificil" 
    onclick="<?php echo $liberaDificil ? "irParaLetras('dificil')" : "alert('Complete o nível médio primeiro!')"; ?>"
>
    Difícil <?php echo $liberaDificil ? "" : "🔒"; ?>
</button>

</main>

<footer>
<p>Projeto educacional – Libras & IA</p>
</footer>

<script src="js/nivel.js"></script>

</body>
</html>