<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(["erro" => "nao logado"]);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$stmt = $conn->prepare("
    SELECT COALESCE(pontos, 0) AS pontos 
    FROM usuarios 
    WHERE id = ?
");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    echo json_encode(["pontos" => (int)$row['pontos']]);
} else {
    echo json_encode(["pontos" => 0]);
}
?>