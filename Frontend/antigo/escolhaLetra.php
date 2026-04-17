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
<meta charset="UTF-8">
<title>Escolher Letra</title>
<link rel="stylesheet" href="css/treinos.css" />
</head>

<body>

<h2 id="tituloNivel"></h2>

<div id="letras"></div>

<script src="js/letras.js"></script>

</body>
</html>