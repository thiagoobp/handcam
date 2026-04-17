<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "handcam"; 

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

// 🔧 opcional (recomendado)
$conn->set_charset("utf8mb4");
?>