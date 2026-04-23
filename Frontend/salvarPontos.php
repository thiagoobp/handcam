<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_user'])) {
    echo json_encode(["erro" => "usuario nao logado"]);
    exit;
}

$id_user = $_SESSION['id_user'];

// pegar JSON
$dados = json_decode(file_get_contents("php://input"), true);

$pontos = intval($dados['pontos'] ?? 0);
$modo = $dados['modo'] ?? null;

if (!$modo || !$pontos) {
    echo json_encode(["erro" => "dados incompletos"]);
    exit;
}

// mapear modo
if ($modo === 'Alfabeto') $id_modo = 1;
elseif ($modo === 'Numeros') $id_modo = 2;
elseif ($modo === 'Perguntas') $id_modo = 3;
elseif ($modo === 'Palavras') $id_modo = 4;
else {
    echo json_encode(["erro" => "modo invalido"]);
    exit;
}

// verifica se já existe
$sql = "SELECT pontos FROM pontos WHERE id_user = ? AND id_modo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id_user, $id_modo);
$stmt->execute();
$res = $stmt->get_result();

if ($row = $res->fetch_assoc()) {

    $novo = $row['pontos'] + $pontos;

    $upd = "UPDATE pontos SET pontos = ? WHERE id_user = ? AND id_modo = ?";
    $stmt2 = $conn->prepare($upd);
    $stmt2->bind_param("iii", $novo, $id_user, $id_modo);
    $stmt2->execute();

} else {

    $ins = "INSERT INTO pontos (id_user, id_modo, pontos) VALUES (?, ?, ?)";
    $stmt2 = $conn->prepare($ins);
    $stmt2->bind_param("iii", $id_user, $id_modo, $pontos);
    $stmt2->execute();
}

echo json_encode([
    "status" => "ok",
    "modo" => $modo,
    "pontos" => $pontos
]);