<?php
// inicia a sessão - precisa chamar isso em todas as páginas
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

function estaLogado() {
    return isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
}

function usuarioLogado() {
    if (estaLogado()) {
        return [
            'id'   => $_SESSION['usuario_id'],
            'nome' => $_SESSION['usuario_nome'],
            'email' => $_SESSION['usuario_email']
        ];
    }
    return null;
}

// redireciona pra login se não tiver logado
function exigirLogin() {
    if (!estaLogado()) {
        header("Location: ../pages/login.php?msg=precisa_login");
        exit;
    }
}

function redirecionar($url) {
    header("Location: $url");
    exit;
}
?>
