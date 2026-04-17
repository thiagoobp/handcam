<?php
// Inicia a sessão
session_start();

// Remove todas as variáveis da sessão
$_SESSION = [];

// Destroi a sessão
session_destroy();

// (Opcional) Remove cookie da sessão também
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Redireciona para a página de login ou home
header("Location: login.php");
exit;
?>