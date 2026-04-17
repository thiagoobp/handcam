<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_user'])) {
    echo json_encode(["erro" => "nao logado"]);
    exit;
}

$id_user = $_SESSION['id_user'];

$sql = "SELECT SUM(pontuacao) as total FROM progresso WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();

$res = $stmt->get_result();
$row = $res->fetch_assoc();

echo json_encode([
    "pontos" => $row['total'] ?? 0
]);
?>