<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_user'])) {
    echo json_encode(["erro" => "usuario nao logado"]);
    exit;
}

$id_user = $_SESSION['id_user'];

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["erro" => "sem dados"]);
    exit;
}

// =====================
// DADOS RECEBIDOS
// =====================
$pontos = $data['pontos'] ?? 0;
$modo = $data['modo'] ?? 'Alfabeto';

if ($modo === 'Alfabeto') {
    $id_modo = 1;
} elseif ($modo === 'Numeros') {
    $id_modo = 2;
} else {
    $id_modo = 0; // fallback
}
// =====================
// INSERIR PONTOS
// =====================
$stmt = $conn->prepare("
INSERT INTO pontos (id_user, id_modo, pontos)
VALUES (?, ?, ?)
");

$stmt->bind_param("iii", $id_user, $id_modo, $pontos);
$stmt->execute();
$stmt->close();

echo json_encode([
    "status" => "ok",
    "modo" => $modo,
    "pontos" => $pontos
]);
?>