<?php
$titulo_pagina = 'Nova Notícia';
require_once '../includes/sessao.php';
require_once '../includes/banco.php';

exigirLogin();

$erro  = '';
$titulo_campo = $conteudo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo_campo = trim($_POST['titulo']   ?? '');
    $conteudo     = trim($_POST['conteudo'] ?? '');

    if (empty($titulo_campo)) {
        $erro = 'O título da notícia é obrigatório.';
    } elseif (strlen($titulo_campo) < 5) {
        $erro = 'O título precisa ter pelo menos 5 caracteres.';
    } elseif (empty($conteudo)) {
        $erro = 'Escreva o conteúdo da notícia antes de publicar.';
    } elseif (strlen($conteudo) < 20) {
        $erro = 'O conteúdo está muito curto. Escreva mais um pouco!';
    } else {
        $conn     = conectar();
        $autor_id = $_SESSION['usuario_id'];

        $stmt = $conn->prepare("INSERT INTO noticias (titulo, conteudo, autor_id) VALUES (?, ?, ?)");
        $stmt->bind_param("ssi", $titulo_campo, $conteudo, $autor_id);

        if ($stmt->execute()) {
            $novo_id = $conn->insert_id;
            $stmt->close();
            $conn->close();
            redirecionar('../index.php?msg=noticia_publicada');
        } else {
            $erro = 'Erro ao salvar a notícia. Tente novamente.';
        }

        $stmt->close();
        $conn->close();
    }
}

require_once '../includes/cabecalho.php';
?>

<a href="../index.php" class="link-voltar">← Voltar para o início</a>

<div class="form-container-grande">
    <h2 class="form-titulo">Publicar nova notícia</h2>
    <p class="form-subtitulo">Preencha os campos abaixo. A notícia vai aparecer na página principal assim que publicar.</p>

    <?php if ($erro): ?>
        <div class="alerta alerta-erro"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-grupo">
            <label for="titulo">Título da notícia *</label>
            <input type="text" id="titulo" name="titulo"
                   value="<?= htmlspecialchars($titulo_campo) ?>"
                   placeholder="Um título claro e direto..."
                   maxlength="200"
                   required autofocus>
        </div>

        <div class="form-grupo">
            <label for="conteudo">
                Conteúdo *
                <span style="font-weight:normal;color:#aaa;">(separe os parágrafos com uma linha em branco)</span>
            </label>
            <textarea id="conteudo" name="conteudo" 
                      placeholder="Escreva a notícia aqui..."
                      required><?= htmlspecialchars($conteudo) ?></textarea>
        </div>

        <div style="display:flex; gap:10px; align-items:center;">
            <button type="submit" class="btn btn-primario">Publicar agora</button>
            <a href="../index.php" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

<?php require_once '../includes/rodape.php'; ?>
