<?php
session_start();

if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <link rel="stylesheet" href="css/palavras.css">
  <title>VLibras com Enter</title>

</head>
<body>

  <input type="text" id="inputTexto" placeholder="Digite a palavra ou frase" autocomplete="off" />

  <div id="lista-palavras" aria-live="polite" role="list" aria-label="Lista de palavras traduzidas"></div>

  <div id="texto-para-traduzir" tabindex="0" aria-live="polite" role="region"></div>

  <!-- VLibras -->
  <div vw class="enabled">
    <div vw-access-button class="active"></div>
    <div vw-plugin-wrapper>
      <div class="vw-plugin-top-wrapper"></div>
    </div>
  </div>

  <script src="https://vlibras.gov.br/app/vlibras-plugin.js"></script>
  <script src="js/palavras.js"></script>

</body>
</html>