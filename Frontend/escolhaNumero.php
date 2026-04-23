<?php
session_start();
include 'db.php';

// verifica login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// pega nível do usuário
$sql = "SELECT nivel FROM user WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();

// mapa de nível
$mapaNivel = [
  1 => 'facil',
  2 => 'medio',
  3 => 'dificil'
];
$nivel = $mapaNivel[$user['nivel']] ?? 'facil';

// pega pontos apenas do modo Números (id_modo = 2)
$sql2 = "SELECT COALESCE(SUM(pontos),0) AS pontos_numero 
         FROM pontos 
         WHERE id_user = ? AND id_modo = 2";
$stmt2 = $conn->prepare($sql2);
$stmt2->bind_param("i", $id_user);
$stmt2->execute();
$res2 = $stmt2->get_result();
$row2 = $res2->fetch_assoc();
$pontosNumero = $row2['pontos_numero'] ?? 0;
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
<p>Pontos neste modo: <?php echo $pontosNumero; ?></p>

<div id="letras"></div>
</main>

<footer>
<p>Projeto educacional – Libras & IA</p>
</footer>

<script>
  const nivelAtual = "<?php echo $nivel; ?>";
  const pontosNumeroModo = <?php echo $pontosNumero; ?>;
</script>

<script src="js/escolha_numeros.js"></script>

</body>
</html>