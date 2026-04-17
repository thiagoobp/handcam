<?php
include 'db.php';

// 🔥 ranking baseado na soma das pontuações
$sql = "
SELECT u.nome, SUM(p.pontuacao) AS total_pontos
FROM user u
LEFT JOIN progresso p ON u.id_user = p.id_user
GROUP BY u.id_user
ORDER BY total_pontos DESC
LIMIT 10
";

$result = $conn->query($sql);

// 🔥 exibição
while ($row = $result->fetch_assoc()) {

    $pontos = $row['total_pontos'] ?? 0;

    echo $row['nome'] . " - " . $pontos . " pontos<br>";
}
?>