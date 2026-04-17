<?php
session_start();
// padrão do sistema corrigido
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>HandCam · Tradução em Libras</title>

  <link rel="stylesheet" href="css/palavras.css">
</head>
<body>

  <!--  campo de entrada -->
  <input 
    type="text" 
    id="inputTexto" 
    placeholder="Digite a palavra ou frase" 
    autocomplete="off" 
  />

  <!--  lista dinâmica -->
  <div 
    id="lista-palavras" 
    aria-live="polite" 
    role="list" 
    aria-label="Lista de palavras traduzidas">
  </div>

  <!--  área que o VLibras usa -->
  <div 
    id="texto-para-traduzir" 
    tabindex="0" 
    aria-live="polite" 
    role="region">
  </div>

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