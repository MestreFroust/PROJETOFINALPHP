<?php
$titulo_pagina = 'Entrar';
require_once '../includes/sessao.php';
require_once '../includes/banco.php';

if (estaLogado()) {
    redirecionar('../index.php');
}

$erro  = '';
$email = '';
$msg   = $_GET['msg'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha']      ?? '';

    if (empty($email) || empty($senha)) {
        $erro = 'Informe o e-mail e a senha para entrar.';
    } else {
        $conn = conectar();
        $stmt = $conn->prepare("SELECT id, nome, email, senha FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $resultado = $stmt->get_result();

        if ($resultado->num_rows === 1) {
            $usuario = $resultado->fetch_assoc();

            if (password_verify($senha, $usuario['senha'])) {
                // login ok!
                $_SESSION['usuario_id']    = $usuario['id'];
                $_SESSION['usuario_nome']  = $usuario['nome'];
                $_SESSION['usuario_email'] = $usuario['email'];
                $stmt->close();
                $conn->close();
                redirecionar('../index.php?msg=login_ok');
            } else {
                $erro = 'Senha incorreta. Tente novamente.';
            }
        } else {
            $erro = 'E-mail não encontrado. Verifique ou cadastre-se.';
        }

        $stmt->close();
        $conn->close();
    }
}

require_once '../includes/cabecalho.php';
?>

<a href="../index.php" class="link-voltar">← Voltar para o início</a>

<div class="form-container">
    <h2 class="form-titulo">Entrar no portal</h2>
    <p class="form-subtitulo">Acesse sua conta para publicar e gerenciar notícias.</p>

    <?php if ($msg === 'precisa_login'): ?>
        <div class="alerta alerta-info">Você precisa estar logado para fazer isso.</div>
    <?php endif; ?>

    <?php if ($erro): ?>
        <div class="alerta alerta-erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-grupo">
            <label for="email">E-mail</label>
            <input type="email" id="email" name="email" 
                   value="<?= htmlspecialchars($email) ?>"
                   placeholder="seu@email.com"
                   required autofocus>
        </div>

        <div class="form-grupo">
            <label for="senha">Senha</label>
            <input type="password" id="senha" name="senha" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-primario btn-bloco">Entrar</button>
    </form>

    <p style="text-align:center; margin-top:20px; font-size:13px; color:#666;">
        Ainda não tem conta? <a href="cadastro.php">Cadastre-se grátis</a>
    </p>
</div>

<?php require_once '../includes/rodape.php'; ?>
