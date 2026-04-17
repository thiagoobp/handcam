<?php
session_start();
include 'db.php';

// 🔒 corrigido: padrão do sistema
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// 🔥 (opcional) pegar nível do usuário
$sql = "SELECT nivel FROM user WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$res = $stmt->get_result();

$user = $res->fetch_assoc();
$nivel = $user['nivel'] ?? 1;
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

<?php
// 🔥 gera números dinamicamente
for ($i = 0; $i <= 9; $i++) {
    echo "<a href='reconhecimentoNumero.php?numero=$i'>$i</a>";
}
?>

</div>

</main>

<footer>
<p>Projeto educacional – Libras & IA</p>
</footer>

</body>
</html>