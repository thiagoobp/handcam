<?php
session_start();
include 'db.php';

if (!isset($_SESSION['id_user'])) {
    echo json_encode(["erro" => "nao logado"]);
    exit;
}

$id_user = $_SESSION['id_user'];

$sql = "SELECT id_modo, SUM(pontos) AS total
        FROM pontos
        WHERE id_user = ?
        GROUP BY id_modo";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();

$res = $stmt->get_result();

$modos = [
    "1" => 0,
    "2" => 0,
    "3" => 0,
    "4" => 0
];

while ($row = $res->fetch_assoc()) {
    $modos[$row["id_modo"]] = (int)$row["total"];
}

echo json_encode($modos);
?>