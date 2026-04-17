    <?php
    session_start();
    include 'db.php';

    if (!isset($_SESSION['id_user'])) {
        echo json_encode(["erro" => "nao logado"]);
        exit;
    }

    $id_user = $_SESSION['id_user'];

$sql = "SELECT pontuacao 
        FROM progresso 
        WHERE id_user = ? AND id_aula = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $id_user, $id_modo);
$stmt->execute();

$res = $stmt->get_result();
$row = $res->fetch_assoc();

echo json_encode([
    "pontos" => $row['total'] ?? 0
]);
    ?>