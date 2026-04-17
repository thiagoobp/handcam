<?php
include 'db.php';

$result = $conn->query("
  SELECT nome, pontos 
  FROM usuarios 
  ORDER BY pontos DESC 
  LIMIT 10
");

while ($row = $result->fetch_assoc()) {
    echo $row['nome'] . " - " . $row['pontos'] . "<br>";
}
?>