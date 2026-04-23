<?php
session_start();
include 'db.php';

// verifica login
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

$id_user = $_SESSION['id_user'];

// pega nível do usuário
$sql = "SELECT nivel FROM user WHERE id_user = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$res = $stmt->get_result();
$user = $res->fetch_assoc();
$nivel = $user['nivel'] ?? 'facil';

// pega pontos do MODO ALFABETO (id_modo = 1)
$sqlPontos = "SELECT COALESCE(SUM(pontos), 0) as total_pontos
              FROM pontos
              WHERE id_user = ? AND id_modo = 1";
$stmt2 = $conn->prepare($sqlPontos);
$stmt2->bind_param("i", $id_user);
$stmt2->execute();
$res2 = $stmt2->get_result();
$row = $res2->fetch_assoc();
$pontos = $row['total_pontos'] ?? 0;

// pega aulas disponíveis
$sql2 = "SELECT id_aula, nome FROM aula ORDER BY nome";
$result = $conn->query($sql2);

// mapa nível
$mapaNivel = [1=>'facil', 2=>'medio', 3=>'dificil'];
$nivel = $mapaNivel[$user['nivel']] ?? 'facil';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8" />
<title>Treino de Alfabeto</title>
<link rel="stylesheet" href="css/escolhaLetra.css" />
</head>
<body>

<div class="topbar">
    <div class="menu">
        <h1>Selecione a letra</h1>
    </div>
</div>

<div class="hero">
    
<main>
<p>Pontos neste modo: <?php echo $pontos; ?></p>

<div id="letras"></div>
</main>

</div>

<script>
  // dados vindos do PHP
  const nivelAtual = "<?php echo $nivel; ?>";
  const pontosUsuario = <?php echo $pontos; ?>;
</script>

<script src="js/escolha_letras.js"></script>
</body>
</html>