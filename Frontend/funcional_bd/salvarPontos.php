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

$pontos = $data['pontos'] ?? 0;
$id_aula = $data['modo'] ?? 1;
$status = "concluido";

// 🔥 pega total atual
$sqlTotal = "SELECT SUM(pontuacao) as total FROM progresso WHERE id_user = ?";
$stmtTotal = $conn->prepare($sqlTotal);
$stmtTotal->bind_param("i", $id_user);
$stmtTotal->execute();

$resTotal = $stmtTotal->get_result();
$rowTotal = $resTotal->fetch_assoc();

$totalAtual = (int) ($rowTotal['total'] ?? 0);
$stmtTotal->close();

// 🔥 soma com novos pontos
$totalPontos = $totalAtual + $pontos;

// 🔥 buscar dificuldade correta
$sqlNivel = "
SELECT id_dificuldade 
FROM dificuldade 
WHERE pontos_minimos <= ?
ORDER BY pontos_minimos DESC 
LIMIT 1
";

$stmtNivel = $conn->prepare($sqlNivel);
$stmtNivel->bind_param("i", $totalPontos);
$stmtNivel->execute();

$resNivel = $stmtNivel->get_result();
$rowNivel = $resNivel->fetch_assoc();

$id_dificuldade = $rowNivel['id_dificuldade'] ?? 1;
$stmtNivel->close();

// 🔥 INSERT ou UPDATE
$stmt = $conn->prepare("
INSERT INTO progresso (id_user, id_aula, status, pontuacao, data_conclusao, id_dificuldade)
VALUES (?, ?, ?, ?, CURDATE(), ?)
ON DUPLICATE KEY UPDATE
pontuacao = pontuacao + VALUES(pontuacao),
data_conclusao = CURDATE(),
id_dificuldade = VALUES(id_dificuldade),
status = 'concluido'
");

$stmt->bind_param("iisii", $id_user, $id_aula, $status, $pontos, $id_dificuldade);
$stmt->execute();
$stmt->close();

// 🔥 atualizar nível do usuário
$sqlUpdate = "UPDATE user SET nivel = ? WHERE id_user = ?";
$stmtUpdate = $conn->prepare($sqlUpdate);
$stmtUpdate->bind_param("ii", $id_dificuldade, $id_user);
$stmtUpdate->execute();
$stmtUpdate->close();

// ✅ resposta
echo json_encode([
    "status" => "ok",
    "id_dificuldade" => $id_dificuldade,
    "pontos_totais" => $totalPontos
]);
?>