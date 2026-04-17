<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['usuario_id'])) {
    echo json_encode(["erro" => "nao logado"]);
    exit;
}

$usuario_id = $_SESSION['usuario_id'];

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["erro" => "sem dados"]);
    exit;
}

$pontos = $data['pontos'] ?? 0;
$modo = $data['modo'] ?? '';
$dificuldade = $data['dificuldade'] ?? '';

// =====================
// ATUALIZA USUARIO
// =====================
$stmt = $conn->prepare("
    UPDATE usuarios 
    SET pontos = COALESCE(pontos, 0) + ? 
    WHERE id = ?
");
$stmt->bind_param("ii", $pontos, $usuario_id);
$stmt->execute();

// =====================
// SALVA PARTIDA
// =====================
$stmt2 = $conn->prepare("
    INSERT INTO partidas (usuario_id, pontos_ganhos, modo, dificuldade)
    VALUES (?, ?, ?, ?)
");

$stmt2->bind_param("iiss", $usuario_id, $pontos, $modo, $dificuldade);

if (!$stmt2->execute()) {
    echo json_encode([
        "erro" => "INSERT falhou",
        "msg" => $stmt2->error
    ]);
    exit;
}

echo json_encode([
    "ok" => true,
    "usuario_id" => $usuario_id
]);
exit;
echo json_encode([
  "db" => $conn->query("SELECT DATABASE()")->fetch_row()[0]
]);
exit;
?>