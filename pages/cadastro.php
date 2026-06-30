<?php
$titulo_pagina = 'Criar Conta';
require_once '../includes/sessao.php';
require_once '../includes/banco.php';

// se já tiver logado, manda pra home
if (estaLogado()) {
    redirecionar('../index.php');
}

$erro  = '';
$sucesso = '';
$nome  = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome  = trim($_POST['nome']  ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha']      ?? '';
    $senha2= $_POST['senha2']     ?? '';

    // validações básicas
    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = 'Preencha todos os campos obrigatórios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erro = 'Digite um e-mail válido.';
    } elseif (strlen($senha) < 6) {
        $erro = 'A senha precisa ter pelo menos 6 caracteres.';
    } elseif ($senha !== $senha2) {
        $erro = 'As senhas não conferem. Tente novamente.';
    } else {
        $conn = conectar();

        // checar se email já existe
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $erro = 'Esse e-mail já está cadastrado. Tente fazer login.';
        } else {
            $senha_hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            $stmt2->bind_param("sss", $nome, $email, $senha_hash);

            if ($stmt2->execute()) {
                // faz login automático após cadastro
                $_SESSION['usuario_id']    = $conn->insert_id;
                $_SESSION['usuario_nome']  = $nome;
                $_SESSION['usuario_email'] = $email;
                $stmt2->close();
                $conn->close();
                redirecionar('../index.php?msg=cadastro_ok');
            } else {
                $erro = 'Erro ao criar a conta. Tente novamente.';
            }
            $stmt2->close();
        }

        $stmt->close();
        $conn->close();
    }
}

require_once '../includes/cabecalho.php';
?>

<a href="../index.php" class="link-voltar">← Voltar para o início</a>

<div class="form-container">
    <h2 class="form-titulo">Criar conta</h2>
    <p class="form-subtitulo">Cadastre-se para publicar notícias no portal.</p>

    <?php if ($erro): ?>
        <div class="alerta alerta-erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-grupo">
            <label for="nome">Seu nome completo *</label>
            <input type="text" id="nome" name="nome" 
                   value="<?= htmlspecialchars($nome) ?>" 
                   placeholder="Ex: Maria Souza"
                   required>
        </div>

        <div class="form-grupo">
            <label for="email">E-mail *</label>
            <input type="email" id="email" name="email" 
                   value="<?= htmlspecialchars($email) ?>"
                   placeholder="seu@email.com"
                   required>
        </div>

        <div class="form-grupo">
            <label for="senha">Senha * <span style="font-weight:normal;color:#aaa;">(mínimo 6 caracteres)</span></label>
            <input type="password" id="senha" name="senha" placeholder="••••••••" required>
        </div>

        <div class="form-grupo">
            <label for="senha2">Confirmar senha *</label>
            <input type="password" id="senha2" name="senha2" placeholder="••••••••" required>
        </div>

        <button type="submit" class="btn btn-primario btn-bloco">Criar minha conta</button>
    </form>

    <p style="text-align:center; margin-top:20px; font-size:13px; color:#666;">
        Já tem conta? <a href="login.php">Fazer login</a>
    </p>
</div>

<?php require_once '../includes/rodape.php'; ?>
