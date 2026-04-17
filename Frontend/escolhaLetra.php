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
<meta charset="UTF-8">
<title>Escolher Letra</title>
<link rel="stylesheet" href="css/escolhaLetra.css" />
</head>

<body>
<div class="hero">
<h2 id="tituloNivel">Nível <?php echo $nivel; ?></h2>

<div id="letras">
</div>
</div>
<script src="js/escolha_letras.js"></script>

</body>
</html>